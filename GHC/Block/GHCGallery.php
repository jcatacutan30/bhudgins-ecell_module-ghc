<?php
namespace Ecell\GHC\Block;

use \Magento\Catalog\Block\Product\Context;
use \Magento\Catalog\Model\Product\Gallery\ImagesConfigFactoryInterface;
use \Magento\Catalog\Model\Product\Image\UrlBuilder;
use \Magento\Framework\Json\EncoderInterface;
use \Magento\Framework\Stdlib\ArrayUtils;

class GHCGallery extends \Magento\Catalog\Block\Product\View\Gallery
{
    public function __construct(
        Context $context,
        ArrayUtils $arrayUtils,
        EncoderInterface $jsonEncoder,
        array $data = [],
        ImagesConfigFactoryInterface $imagesConfigFactory = null,
        array $galleryImagesConfig = [],
        UrlBuilder $urlBuilder = null
    )
	{
		parent::__construct(
            $context,  $arrayUtils, $jsonEncoder, $data,
            $imagesConfigFactory, $galleryImagesConfig, $urlBuilder
        );
	}

	public function getMessage()
	{
		return __('Hello!');
	}
}
