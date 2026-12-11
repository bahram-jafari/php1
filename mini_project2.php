<?php 
define ("tax_rate", 0.005);


$products = [
  [
  "name" => "apple",
  "price" => 160,
  "quantity" => 4
  ],

    [
  "name" => "banana",
  "price" => 80,
  "quantity" => 3
  ],

    [
  "name" => "watermelon",
  "price" => 100,
  "quantity" => 1
  ],

    [
  "name" => "pomegrant",
  "price" => 120,
  "quantity" => 4
  ],

    [
  "name" => "apricot",
  "price" => 150,
  "quantity" => 3
  ],

  ];


function calculateLineTotal($price, $quantity){
  return $price * $quantity;
}


function calculate_discount($amount){
  if ($amount >= 1000) {
    return $amount * 0.10;
  } elseif ($amount >= 500){
    return $amount * 0.05;
  } else {
    return 0;
  }
}


function calculate_tax($amount){
  return $amount * tax_rate;
}


function final_Payable($subtotal, $discount, $tax){
  return ($subtotal - $discount) + $tax;
}


$subtotal = 0;
foreach ($products as $product){
  $subtotal += calculateLineTotal($product["price"], $product["quantity"]);
}


$discount = calculate_discount($subtotal);
$amount_after_discount = $subtotal - $discount;


$tax = calculate_tax($amount_after_discount);
$finaltotal = final_Payable($subtotal, $discount, $tax);
?>


<!DOCTYPE html>
<html lang="en">
  <html>
  <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bill Invoice</title>
</head>

<style>
   body{
    background-color: #928f8f9e;
    font-family: Arial, Helvetica, sans-serif;
    padding: 30px;
  }

h1{
  text-align: center;
}

table{
  width: 100%;
  border-collapse: collapse;
}

th, td{
  padding: 12px;
  border: 1px solid #514f4f;
  text-align: left;
}

th{
  background-color: #333;
  color: white;
}

.total{
  font-size: 20px;
  font-weight: bold;
}
</style>

<body>

  <div class="card">
    <h1>Product Invoice</h1>

    <table>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Initial Price</th>
      </tr>

      <?php foreach ($products as $product): ?>
    

      <tr>
        <td><?php echo $product["name"]; ?></td>
        <td><?php echo number_format($product["price"], 2); ?></td> 
        <td><?php echo $product["quantity"]; ?></td>
        <td><?php echo number_format(
          calculateLineTotal($product["price"], $product["quantity"]), 2);
         ?>
         </td>
      </tr>
      <?php endforeach; ?>

      <tr>
        <td colspan="3"><strong>Original Price</strong></td>
        <td>$<?php echo number_format($subtotal, 2); ?>
      </td>
      </tr>
      
      <tr>
        <td colspan="3"><strong>Discounted Amount</strong></td>
        <td><strong>$<?php echo number_format($discount, 2); ?></strong></td>
      </tr>
      
      <tr>  
        <td colspan="3"><strong>Payable amount after Discount</strong></td>
        <td><strong>$<?php echo number_format($amount_after_discount, 2); ?></strong></td>
      </tr>

      <tr>
        <td colspan="3"><strong>Tax</strong></td>
        <td>$<?php echo number_format($tax, 2); ?></td>
      </tr>

      <tr class="total">
        <td colspan="3">Final Total</td>
        <td style="color: red;">$<?php echo number_format($finaltotal, 2); ?></td>
      </tr>

    </table>
  </div>
</body>
</html>