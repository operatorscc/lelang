<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\Order;

class ProductController
{
    public function index()
    {
        // Fetch all products from the database
        $products = Product::all();
        // Load the product listing view
        require_once '../app/Views/product/list.php';
    }

    public function show($id)
    {
        // Fetch a single product by its ID
        $product = Product::find($id);
        // Load the product detail view
        require_once '../app/Views/product/show.php';
    }

    public function create()
    {
        // Load the view for creating a new product
        require_once '../app/Views/product/create.php';
    }

    public function store($data)
    {
        // Validate and save the new product to the database
        $product = new Product();
        $product->name = $data['name'];
        $product->description = $data['description'];
        $product->price = $data['price'];
        $product->save();

        // Redirect to the product listing page
        header('Location: /products');
    }

    public function edit($id)
    {
        // Fetch the product to edit
        $product = Product::find($id);
        // Load the edit product view
        require_once '../app/Views/product/edit.php';
    }

    public function update($id, $data)
    {
        // Update the product details in the database
        $product = Product::find($id);
        $product->name = $data['name'];
        $product->description = $data['description'];
        $product->price = $data['price'];
        $product->save();

        // Redirect to the product detail page
        header('Location: /products/' . $id);
    }

    public function delete($id)
    {
        // Delete the product from the database
        $product = Product::find($id);
        $product->delete();

        // Redirect to the product listing page
        header('Location: /products');
    }
}