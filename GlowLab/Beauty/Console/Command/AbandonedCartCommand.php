<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use GlowLab\Beauty\Model\Mail\AbandonedCarts;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:abandoned-cart [--now]. --now ignores the waiting time, for a demo.
 */
class AbandonedCartCommand extends Command
{
    public function __construct(private readonly State $state, private readonly AbandonedCarts $service)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:abandoned-cart')->setDescription('Email people who left a cart')
            ->addOption('now', null, InputOption::VALUE_NONE, 'Ignore the waiting time');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sent = $this->state->emulateAreaCode(
            Area::AREA_FRONTEND,
            fn () => $this->service->run((bool)$input->getOption('now'))
        );
        $output->writeln("Emails sent: $sent");
        return Command::SUCCESS;
    }
}
