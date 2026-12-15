<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Observer;

use GlowLab\Beauty\ViewModel\ReviewExtras;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\Message\ManagerInterface;

/**
 * Keeps the skin type, photo and purchase check that came with a review posted from the storefront.
 */
class SaveReviewExtra implements ObserverInterface
{
    private const MAX_BYTES = 2097152;
    private const MAX_SIDE = 1200;

    public function __construct(
        private readonly Http $request,
        private readonly ResourceConnection $resource,
        private readonly Filesystem $filesystem,
        private readonly ReviewExtras $extras,
        private readonly ManagerInterface $messages
    ) {
    }

    public function execute(Observer $observer): void
    {
        if ($this->request->getFullActionName() !== 'review_product_post') {
            return;
        }
        $review = $observer->getEvent()->getDataObject();
        $reviewId = (int)$review->getId();
        if (!$reviewId) {
            return;
        }
        $skin = (int)$this->request->getPost('skin_type');
        $db = $this->resource->getConnection();
        $db->insertOnDuplicate($this->resource->getTableName('glowlab_review_extra'), [
            'review_id' => $reviewId,
            'skin_type' => isset($this->extras->skinOptions()[$skin]) ? (string)$skin : null,
            'photo' => $this->storePhoto(),
            'verified' => $this->bought((int)$review->getCustomerId(), (int)$review->getEntityPkValue()) ? 1 : 0,
        ], ['skin_type', 'photo', 'verified']);
    }

    private function bought(int $customerId, int $productId): bool
    {
        if (!$customerId) {
            return false;
        }
        $db = $this->resource->getConnection();
        return (bool)$db->fetchOne(
            $db->select()->from(['i' => $this->resource->getTableName('sales_order_item')], 'item_id')
                ->join(['o' => $this->resource->getTableName('sales_order')], 'o.entity_id = i.order_id', [])
                ->where('o.customer_id = ?', $customerId)->where('i.product_id = ?', $productId)
                ->where('o.state <> ?', 'canceled')->limit(1)
        );
    }

    /** Accepts one JPEG or PNG up to 2 MB; the picture is re-encoded, so nothing else can travel inside it. */
    private function storePhoto(): ?string
    {
        $file = $this->request->getFiles('photo');
        $file = is_object($file) ? $file->toArray() : $file;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $data = ($file['error'] === UPLOAD_ERR_OK && $file['size'] > 0 && $file['size'] <= self::MAX_BYTES
            && is_uploaded_file($file['tmp_name'])) ? file_get_contents($file['tmp_name']) : false;
        $info = $data !== false ? @getimagesizefromstring($data) : false;
        $image = $info && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true) ? @imagecreatefromstring($data) : false;
        if (!$image) {
            $this->messages->addNoticeMessage((string)__('The photo was not added. Use a JPG or PNG of up to 2 MB.'));
            return null;
        }
        $width = imagesx($image);
        $height = imagesy($image);
        if (max($width, $height) > self::MAX_SIDE) {
            $image = imagescale($image, (int)($width >= $height ? self::MAX_SIDE : $width * self::MAX_SIDE / $height));
        }
        $name = bin2hex(random_bytes(12)) . '.jpg';
        ob_start();
        imagejpeg($image, null, 85);
        $jpeg = (string)ob_get_clean();
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $media->create('glowlab/review');
        $media->writeFile('glowlab/review/' . $name, $jpeg);
        return $name;
    }
}
