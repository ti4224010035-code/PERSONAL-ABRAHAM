<?php
// ===============================
// CAPA DE PROCESOS: Consumo del API de Zapatos
// ===============================

$url = "https://dummyjson.com/products/category/mens-shoes";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$shoe = $data['products'][0]; // Primer zapato del catálogo
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mashup de Zapatos - SOA</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            padding: 20px;
            background-color: #e225d9;
        }
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgb(183, 6, 215);
            overflow: hidden;
            width: 360px;
        }
        .card-header {
            background: #09f3e0;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .card-body {
            padding: 20px;
        }
        .shoe-img {
            width: 100%;
            height: auto;
            border-bottom: 1px solid #12bdb1;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin-bottom: 10px;
            border-bottom: 1px solid #e1568e;
            padding-bottom: 5px;
        }
        .price {
            color: #198754;
            font-size: 1.2em;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="card">
    <img src="<?php echo $shoe['thumbnail']; ?>" alt="Zapato" class="shoe-img">
    <img src="<?php echo $shoe['thumbnail']; ?>" alt="Zapato" class="shoe-img">

    <div class="card-header">
        <h2><?php echo $shoe['title']; ?></h2>
    </div>

    <div class="card-body">
        <ul>
            <li><strong>Marca:</strong> <?php echo $shoe['brand']; ?></li>
            <li><strong>Categoría:</strong> <?php echo $shoe['category']; ?></li>
            <li><strong>Precio:</strong> 
                <span class="price">$<?php echo $shoe['price']; ?> USD</span>
            </li>
            <li><strong>Descuento:</strong> <?php echo $shoe['discountPercentage']; ?>%</li>
            <li><strong>Stock:</strong> <?php echo $shoe['stock']; ?> unidades</li>
            <li><strong>Calificación:</strong> ⭐ <?php echo $shoe['rating']; ?></li>
            <li><strong>Descripción:</strong> <?php echo $shoe['description']; ?></li>
        </ul>
    </div>
</div>

</body>
</html>
