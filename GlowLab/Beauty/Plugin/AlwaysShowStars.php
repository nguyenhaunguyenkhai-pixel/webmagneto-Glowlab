<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Plugin;

use Magento\Catalog\Model\Product;
use Magento\Review\Block\Product\ReviewRenderer;

/**
 * Magento hides the rating of a product nobody reviewed; the shop wants empty stars there.
 */
class AlwaysShowStars
{
    public function beforeGetReviewsSummaryHtml(
        ReviewRenderer $subject,
        Product $product,
        $templateType = ReviewRenderer::DEFAULT_VIEW,
        $displayIfNoReviews = false
    ): array {
        return [$product, $templateType, true];
    }
}
