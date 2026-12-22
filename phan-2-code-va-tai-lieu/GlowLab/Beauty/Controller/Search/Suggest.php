<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Controller\Search;

use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Search box suggestions. Without a query: popular words and newest products. With one: matching products.
 */
class Suggest implements HttpGetActionInterface
{
    private const LIMIT = 6;

    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly Visibility $visibility,
        private readonly Image $imageHelper,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function execute(): Json
    {
        $query = trim(mb_substr((string)$this->request->getParam('q', ''), 0, 60));
        $result = $this->jsonFactory->create();
        $result->setHeader('Cache-Control', 'no-store', true);
        return $result->setData([
            'words' => $query === '' ? $this->popularWords() : [],
            'products' => $this->products($query),
        ]);
    }

    /** @return string[] */
    private function popularWords(): array
    {
        return [
            (string)__('serum'), (string)__('sunscreen'), (string)__('lipstick'),
            (string)__('cleanser'), (string)__('toner'), (string)__('combo'),
        ];
    }

    /** @return array<int, array<string, string>> */
    private function products(string $query): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect(['name', 'small_image', 'thumbnail', 'image', 'url_key'])
            ->addAttributeToFilter('status', 1)
            ->setVisibility($this->visibility->getVisibleInSearchIds())
            ->addMinimalPrice()->addFinalPrice()->addUrlRewrite()
            ->setPageSize(self::LIMIT);
        if ($query === '') {
            $collection->setOrder('entity_id', 'DESC');
        } else {
            $like = '%' . addcslashes($query, '%_\\') . '%';
            $collection->addAttributeToFilter([
                ['attribute' => 'name', 'like' => $like],
                ['attribute' => 'sku', 'like' => $like],
            ]);
            $collection->setOrder('name', 'ASC');
        }
        $items = [];
        foreach ($collection as $product) {
            $price = (float)($product->getFinalPrice() ?: $product->getMinimalPrice());
            $items[] = [
                'name' => (string)$product->getName(),
                'url' => (string)$product->getProductUrl(),
                'image' => $this->imageHelper->init($product, 'product_thumbnail_image')->getUrl(),
                'price' => $this->priceCurrency->convertAndFormat($price, false),
            ];
        }
        return $items;
    }
}
