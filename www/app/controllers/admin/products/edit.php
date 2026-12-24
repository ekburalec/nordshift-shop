<?php

$product = getProductById($productId);
requireFound($product);
renderProductForm($product);
