<?php
declare(strict_types=1);

namespace GlowLab\Beauty\ViewModel;

use GlowLab\Beauty\Model\Groups\Catalog;
use Magento\Customer\Api\GroupRepositoryInterface;
use Magento\Customer\Model\Context as CustomerContext;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * The visitor's customer group and the sales open to it. Reads the group from the HTTP context, so it also works
 * in full-page-cached pages (Magento keeps one cached copy per customer group).
 */
class Groups implements ArgumentInterface
{
    private ?string $code = null;

    public function __construct(
        private readonly HttpContext $httpContext,
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly TimezoneInterface $timezone
    ) {
    }

    public function code(): string
    {
        if ($this->code === null) {
            $id = (int)$this->httpContext->getValue(CustomerContext::CONTEXT_GROUP);
            try {
                $this->code = $id === 0 ? Catalog::GUEST : (string)$this->groupRepository->getById($id)->getCode();
            } catch (\Exception $e) {
                $this->code = Catalog::GUEST;
            }
        }
        return $this->code;
    }

    public function isGuest(): bool
    {
        return !$this->httpContext->getValue(CustomerContext::CONTEXT_AUTH);
    }

    /** Description of the visitor's group; unknown groups read as members. */
    public function current(): array
    {
        return Catalog::GROUPS[$this->code()] ?? Catalog::GROUPS[Catalog::MEMBER];
    }

    public function groups(): array
    {
        return Catalog::GROUPS;
    }

    public function today(): string
    {
        return $this->timezone->date()->format('Y-m-d');
    }

    public function calendar(): array
    {
        return Catalog::calendar($this->today());
    }

    public function audience(): ?string
    {
        return Catalog::audience($this->code());
    }

    public function state(array $window): string
    {
        return Catalog::state($window, $this->today());
    }

    /** Sales running for the visitor today, with their window. */
    public function running(): array
    {
        $audience = $this->audience();
        $out = [];
        foreach (Catalog::running($this->code(), $this->today()) as $key) {
            $out[$key] = Catalog::SALES[$key] + ['window' => Catalog::SALES[$key][$audience]];
        }
        return $out;
    }

    /** A sale the member groups are in today, for the sign-in prompt shown to guests. */
    public function memberSale(): ?array
    {
        foreach (Catalog::SALES as $sale) {
            if (Catalog::state($sale['members'], $this->today()) === 'running') {
                return $sale;
            }
        }
        return null;
    }

    public function day(string $ymd): string
    {
        return date('d/m/Y', strtotime($ymd));
    }
}
