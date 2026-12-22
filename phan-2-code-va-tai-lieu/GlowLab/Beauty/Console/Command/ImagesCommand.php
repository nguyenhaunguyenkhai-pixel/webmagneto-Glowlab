<?php
declare(strict_types=1);

namespace GlowLab\Beauty\Console\Command;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Gallery\Processor;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Framework\App\Area;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\State;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Driver\File;
use Magento\Framework\Module\Dir\Reader;
use Magento\Framework\View\DesignInterface;
use Magento\Store\Model\StoreManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * bin/magento glowlab:images - attaches the module's illustrations to the GlowLab products.
 * With --replace, an illustration attached earlier is swapped for the current one.
 */
class ImagesCommand extends Command
{
    public function __construct(
        private readonly State $appState,
        private readonly StoreManagerInterface $storeManager,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly ProductResource $productResource,
        private readonly Filesystem $filesystem,
        private readonly File $file,
        private readonly Reader $moduleReader,
        private readonly Processor $gallery,
        private readonly DesignInterface $design
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('glowlab:images')
            ->setDescription('Attach the GlowLab illustrations to the GlowLab products')
            ->addOption('replace', null, InputOption::VALUE_NONE, 'Replace illustrations attached earlier')
            ->addOption('only', null, InputOption::VALUE_REQUIRED, 'Comma-separated SKUs to handle (default: all)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            return (int)$this->appState->emulateAreaCode(
                Area::AREA_FRONTEND,
                fn () => $this->attach(
                    $output,
                    (bool)$input->getOption('replace'),
                    array_filter(array_map('trim', explode(',', (string)$input->getOption('only'))))
                )
            );
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
    }

    private function attach(OutputInterface $output, bool $replace, array $only = []): int
    {
        $this->storeManager->setCurrentStore(0);
        // Removing an image reads the storefront theme's view.xml, which a console command has not loaded.
        $this->design->setDesignTheme(
            $this->design->getConfigurationDesignTheme(Area::AREA_FRONTEND),
            Area::AREA_FRONTEND
        );
        $source = $this->moduleReader->getModuleDir('', 'GlowLab_Beauty') . '/media/products';
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $media->create('import/glowlab');
        $missing = 0;

        foreach ($this->file->readDirectory($source) as $path) {
            // basename() is safe here: the files ship with this module.
            $sku = basename($path, '.jpg');
            if ($only && !in_array($sku, $only, true)) {
                continue;
            }
            $id = (int)$this->productResource->getIdBySku($sku);
            if (!$id) {
                $output->writeln("<comment>Product $sku not found</comment>");
                $missing++;
                continue;
            }
            // Raw value: a configurable parent without its own image reports a child's through getImage().
            $image = $this->productResource->getAttributeRawValue($id, 'image', 0);
            if (!$replace && $image && $image !== 'no_selection') {
                $output->writeln("Skip $sku (already has an image)");
                continue;
            }
            $product = $this->productRepository->get($sku, true, 0, true);
            if ($replace) {
                $this->removeOwnImages($product, $sku);
            }
            $target = $media->getAbsolutePath("import/glowlab/$sku.jpg");
            $this->file->copy($path, $target);
            $product->addImageToMediaGallery($target, ['image', 'small_image', 'thumbnail'], false, false);
            $this->productResource->save($product);
            $output->writeln("Image added: $sku");
        }

        $this->attachGallery($output, $replace, $only);

        if ($missing) {
            $output->writeln('<error>Run bin/magento glowlab:seed first, then run this command again.</error>');
            return Command::FAILURE;
        }
        $output->writeln('<info>Product images are ready.</info>');
        return Command::SUCCESS;
    }

    /**
     * Extra pictures (media/products-gallery/GL-X_view2.jpg, _view3.jpg) fill the gallery on the product page.
     * They are attached once; a picture already in the gallery is skipped.
     */
    private function attachGallery(OutputInterface $output, bool $replace, array $only = []): void
    {
        $dir = $this->moduleReader->getModuleDir('', 'GlowLab_Beauty') . '/media/products-gallery';
        if (!$this->file->isDirectory($dir)) {
            return;
        }
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $bySku = [];
        foreach ($this->file->readDirectory($dir) as $path) {
            if (preg_match('~^(.+)_view\\d+\\.jpg$~', basename($path), $match)) {
                $bySku[$match[1]][] = $path;
            }
        }
        foreach ($bySku as $sku => $paths) {
            if (($only && !in_array($sku, $only, true)) || !$this->productResource->getIdBySku($sku)) {
                continue;
            }
            $product = $this->productRepository->get($sku, true, 0, true);
            $known = array_map(
                static fn ($entry) => basename((string)$entry->getFile()),
                $product->getMediaGalleryEntries() ?? []
            );
            $added = 0;
            sort($paths);
            foreach ($paths as $path) {
                $name = basename($path);
                if (!$replace && preg_grep('~^' . preg_quote(pathinfo($name, PATHINFO_FILENAME), '~') . '(_\\d+)?\\.jpg$~', $known)) {
                    continue;
                }
                $target = $media->getAbsolutePath('import/glowlab/' . $name);
                $this->file->copy($path, $target);
                $product->addImageToMediaGallery($target, [], false, false);
                $added++;
            }
            if ($added) {
                $this->productResource->save($product);
                $output->writeln("Gallery pictures added: $sku ($added)");
            }
        }
    }

    /**
     * Removes only images named after the SKU (GL-X.jpg, GL-X_1.jpg); pictures added by hand stay.
     */
    private function removeOwnImages(Product $product, string $sku): void
    {
        $pattern = '~/' . preg_quote($sku, '~') . '(_\d+|_view\d+(_\d+)?)?\.jpg$~';
        foreach ($product->getMediaGalleryEntries() ?? [] as $entry) {
            if (preg_match($pattern, (string)$entry->getFile())) {
                $this->gallery->removeImage($product, $entry->getFile());
            }
        }
    }
}
