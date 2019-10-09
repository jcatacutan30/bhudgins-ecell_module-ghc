<?php

namespace Ecell\GHC\Block;

class GHCProduct extends Magento\Catalog\Block\Product
{

        /**
         * Retrieve current product model
         *
         * @return \Magento\Catalog\Model\Product
         */
        public function getProduct()
        {
            $p = parent::getProduct();
            echo 'BOBBYHUDGINS';
            var_dump($p);
            return $p
        }
}
