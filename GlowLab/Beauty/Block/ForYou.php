<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Block;

use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Template;

/**
 * Data for the "For you" section. Scoring happens in the browser because the page is cached for everyone.
 */
class ForYou extends Template implements IdentityInterface
{
    private const CATEGORY_KEYS = ['skincare', 'makeup', 'bodycare', 'perfume'];

    private ?array $categories = null;

    public function __construct(
        Template\Context $context,
        private readonly CollectionFactory $collectionFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly Visibility $visibility,
        private readonly Image $imageHelper,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly EavConfig $eavConfig,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getOptions(string $code): array
    {
        return $this->eavConfig->getAttribute(Product::ENTITY, $code)->getSource()->getAllOptions(false);
    }

    /**
     * @return array<int, array{key: string, name: string}> demo categories by id, in menu order
     */
    public function getCategories(): array
    {
        if ($this->categories === null) {
            $collection = $this->categoryCollectionFactory->create()
                ->setStoreId($this->_storeManager->getStore()->getId())
                ->addAttributeToSelect(['name', 'url_key'])
                ->addAttributeToFilter('url_key', ['in' => self::CATEGORY_KEYS])
                ->addAttributeToFilter('is_active', 1)
                ->setOrder('position', 'ASC');
            $this->categories = [];
            foreach ($collection as $category) {
                $this->categories[(int)$category->getId()] = [
                    'key' => (string)$category->getUrlKey(),
                    'name' => (string)$category->getName(),
                ];
            }
        }
        return $this->categories;
    }

    public function getProducts(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect(['name', 'small_image', 'gl_skin_type', 'gl_skin_concern'])
            ->addStoreFilter()
            ->addAttributeToFilter('status', Status::STATUS_ENABLED)
            ->setVisibility($this->visibility->getVisibleInSiteIds())
            ->addFinalPrice()
            ->addUrlRewrite()
            ->setOrder('entity_id', 'ASC');

        $categories = $this->getCategories();
        $ids = fn ($value): array => array_values(array_map('intval', array_filter(explode(',', (string)$value))));
        $products = [];
        foreach ($collection as $product) {
            if (!$product->isSaleable()) {
                continue;
            }
            $inCategories = array_intersect_key($categories, array_flip($product->getCategoryIds()));
            $price = $this->priceCurrency->format(
                (float)$product->getPriceInfo()->getPrice('final_price')->getValue(),
                false
            );
            $products[] = [
                'sku' => $product->getSku(),
                'name' => $product->getName(),
                'url' => $product->getProductUrl(),
                'image' => $this->imageHelper->init($product, 'category_page_grid')->getUrl(),
                'price' => $product->getTypeId() === 'configurable' ? __('From') . ' ' . $price : $price,
                'skin' => $ids($product->getData('gl_skin_type')),
                'concerns' => $ids($product->getData('gl_skin_concern')),
                'cat' => $inCategories ? reset($inCategories)['key'] : '',
            ];
        }
        return $products;
    }

    public function getIdentities(): array
    {
        return [Product::CACHE_TAG, Category::CACHE_TAG];
    }
}
