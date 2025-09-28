<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Infrastructure\Repository;

use Kamalo\BookStore\Domain\Repository\BookRepositoryInterface;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\ClientBuilder;
use RuntimeException;

/**
 * Репозиторий книг на базе Elasticsearch.
 * Отвечает за сохранение, поиск и создание индекса.
 */
class ElasticBookRepository implements BookRepositoryInterface
{
    /**
     * @var Elastic\Elasticsearch\Client
     */
    private Client $client;

    public function __construct()
    {
        $this->client = ClientBuilder::create()
            ->setHosts([getenv('ELASTIC_HOST')])
            ->setBasicAuthentication(getenv('ELASTIC_USER'), getenv('ELASTIC_PASSWORD'))
            ->setSSLVerification(false)
            ->build();
    }

    /**
     * Создать индекс для хранения книг.
     *
     * @return void
     */
    public function createIndex(): void
    {
        $params = [
            'index' => getenv('ELASTIC_INDEX'),
            'body' => [
                'settings' => [
                    'analysis' => [
                        'analyzer' => [
                            'ru_morphology' => [
                                'type' => 'russian'
                            ]
                        ]
                    ]
                ],
                'mappings' => [
                    'properties' => [
                        'title' => [
                            'type' => 'text',
                            'analyzer' => 'ru_morphology'
                        ],
                        'category' => [
                            'type' => 'text',
                            'analyzer' => 'ru_morphology',
                            'fields' => [
                                'keyword' => [
                                    'type' => 'keyword'
                                ]
                            ]
                        ],
                        'price' => ['type' => 'float'],
                        'inStock' => ['type' => 'integer']
                    ]
                ]
            ]
        ];

        if ($this->client->indices()->exists(['index' => 'products'])->asBool()) {
            $this->client->indices()->delete(['index' => 'products']);
        }
        $this->client->indices()->create($params);
    }

    /**
     * Найти книги по фильтрам.
     *
     * Поддерживаемые ключи фильтров:
     * - query (string) обязательный
     * - category (string|null)
     * - minPrice (int|null)
     * - maxPrice (int|null)
     *
     * @param array $filters
     * @return Book[] Массив сущностей Book
     */
    public function findByParams(array $filters): array
    {
        $filter = array_values(
            array_filter([
                $filters['category'] !== null ? [
                    'term' => [
                        'category.keyword' => $filters['category']
                    ]
                ] : null,
                $filters['maxPrice'] !== null ? [
                    'range' => [
                        'price' => [
                            'lte' => $filters['maxPrice']
                        ]
                    ]
                ] : null,
                $filters['minPrice'] !== null ? [
                    'range' => [
                        'price' => [
                            'gte' => $filters['minPrice']
                        ]
                    ]
                ] : null,
                $filters['inStock'] !== null ? [
                    'range' => [
                        'inStock' => [
                            'gt' => 0
                        ]
                    ]
                ] : null
            ])
        );

        $params = [
            'index' => getenv('ELASTIC_INDEX'),
            'body'  => [
                'query' => [
                    'bool' => [
                        'must' => [
                            [
                                'multi_match' => [
                                    'query' => $filters['query'],
                                    'fields' => ['title'],
                                    'fuzziness' => 'AUTO'
                                ]
                            ]
                        ],
                        'filter' => $filter
                    ]
                ]
            ],
            'size'  => (int)getenv('SEARCH_SIZE')
        ];

        $response = $this->client->search($params);

        return $response->asArray();
    }

    /**
     * Сохранить массив книг в хранилище.
     *
     * @param Book[] $books
     * @return void
     */
    public function createAll($books): void
    {
        $batches = array_chunk($books, (int)getenv('BATCH_SIZE'));

        foreach ($batches as $batch) {
            $params = ['body' => []];

            foreach ($batch as $book) {
                $params['body'][] = [
                    'index' => [
                        '_index' => getenv('ELASTIC_INDEX'),
                        '_id' => $book->getSku()->getValue()
                    ]
                ];

                $params['body'][] = $book->jsonSerialize();
            }

            $response = $this->client->bulk($params)->asArray();

            if (!empty($response['errors'])) {
                throw new RuntimeException('Были ошибки при пакетной загрузке данных');
            }
        }
    }
}
