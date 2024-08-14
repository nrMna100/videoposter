<?php

	namespace App\Helpers;

	use App\Models\Product;

    class PostHelper
	{
        private Product $product;

        public function __construct(Product $product)
        {
            $this->product = $product;
        }
	}
