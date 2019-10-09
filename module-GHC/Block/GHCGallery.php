<?php

namespace Ecell\GHC\Block;

class GHCGallery extends Magento\Catalog\Block\Product\View\Gallery
{

        /**
         * Retrieve collection of gallery images
         *
         * @return Collection
         */
        public function getGalleryImages()
        {
            $product = $this->getProduct();
            $images = $product->getMediaGalleryImages();
            if (!$images instanceof \Magento\Framework\Data\Collection) {
                return $images;
            }
            foreach ($images as $image) {
                $galleryImagesConfig = $this->getGalleryImagesConfig()->getItems();
                foreach ($galleryImagesConfig as $imageConfig) {
                    $image->setData(
                        $imageConfig->getData('data_object_key'),
                        $this->imageUrlBuilder->getUrl($image->getFile(), $imageConfig['image_id'])
                    );
                }
            }
            return $images;
        }
}
