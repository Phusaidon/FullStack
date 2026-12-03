<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <h2>Exercise 1</h2>
    <?php
        // Your remaining PHP code will go here.

        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }
        // Exercise 2: Associative array
    echo "<h2>Exercise 2</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";

        // Exercise 3: Multi-dimensional array
    echo "<h2>Exercise 3</h2>";

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Gaming Laptop", "category"=>"Laptops", "price"=>125000, "stock"=>5],
        ["id"=>104, "name"=>"Smartphone", "category"=>"Phones", "price"=>32000, "stock"=>10],
        ["id"=>105, "name"=>"Bluetooth Speaker", "category"=>"Audio", "price"=>2500, "stock"=>8]
    ];

    foreach ($products as $item) {
        echo "ID: " . $item["id"] . " | ";
        echo "Name: " . $item["name"] . " | ";
        echo "Category: " . $item["category"] . " | ";
        echo "Price: " . $item["price"] . " | ";
        echo "Stock: " . $item["stock"] . "<br>";
    }

        // Exercise 4: Product list using foreach
    echo "<h2>Exercise 4</h2>";
    echo "<ul>";
    foreach ($products as $item) {
        echo "<li>" . $item["name"] . " - " . $item["category"] .
             " - Price: " . $item["price"] .
             " - Stock: " . $item["stock"] . "</li>";
    }
    echo "</ul>";

    // Exercise 5: Products with price greater than 500
    echo "<h2>Exercise 5</h2>";
    $expensiveProducts = array_filter($products, function ($item) {
        return $item["price"] > 500;
    });

    foreach ($expensiveProducts as $item) {
        echo $item["name"] . " - Price: " . $item["price"] . "<br>";
    }

    // Exercise 6: Products with stock below 10
    echo "<h2>Exercise 6</h2>";
    $lowStockProducts = array_filter($products, function ($item) {
        return $item["stock"] < 10;
    });

    foreach ($lowStockProducts as $item) {
        echo $item["name"] . " - Stock: " . $item["stock"] . "<br>";
    }

    // Exercise 7: Names of all products using array_map
    echo "<h2>Exercise 7</h2>";
    $productNames = array_map(function ($item) {
        return $item["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }

        // Exercise 8: Product display strings using array_map
    echo "<h2>Exercise 8</h2>";
    $displayStrings = array_map(function ($item) {
        return $item["name"] . " - Rs. " . $item["price"];
    }, $products);

    foreach ($displayStrings as $text) {
        echo $text . "<br>";
    }

    // Exercise 9: Total stock value using array_reduce
    echo "<h2>Exercise 9</h2>";
    $totalValue = array_reduce($products, function ($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $totalValue . "<br>";

    // Exercise 10: Count products in stock using array_reduce
    echo "<h2>Exercise 10</h2>";
    $inStockCount = array_reduce($products, function ($count, $item) {
        return $item["stock"] > 0 ? $count + 1 : $count;
    }, 0);

    echo "Products in stock: " . $inStockCount . "<br>";

    // Exercise 11: Reversed catalogue
    echo "<h2>Exercise 11</h2>";
    $reversedProducts = array_reverse($products);

    echo "<h3>Original Order</h3>";
    foreach ($products as $item) {
        echo $item["id"] . " - " . $item["name"] . "<br>";
    }

    echo "<h3>Reversed Order</h3>";
    foreach ($reversedProducts as $item) {
        echo $item["id"] . " - " . $item["name"] . "<br>";
    }

    // Exercise 12: formatPrice function
    echo "<h2>Exercise 12</h2>";
    function formatPrice($price) {
        return "Rs. " . $price;
    }

    foreach ($products as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }

        // Exercise 13: Products at or below a price limit
    echo "<h2>Exercise 13</h2>";

    function getProductsUnderPrice($products, $maxPrice) {
        return array_filter($products, function ($item) use ($maxPrice) {
            return $item["price"] <= $maxPrice;
        });
    }

    $affordableProducts = getProductsUnderPrice($products, 1000);

    foreach ($affordableProducts as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }
    ?>
</body>
</html>
