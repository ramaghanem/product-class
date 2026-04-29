<?php

// class Product {
//     public $name;
//     public $price;
//     public $description;
//     public $image;

//     public function __construct($name, $price, $description, $image) {
//         $this->name = $name;
//         $this->price = $price;
//         $this->description = $description;
//         $this->image = $image;
//     }

//     public function uploadImage($img) {
//         $this->image = $img;
//     }

//     public function calcPrice() {
//         return $this->price;
//     }
// }




// class Book extends Product {

//     public $publishers = [];
//     public $writer;
//     public $color;
//     public $supplier;

//     public function __construct($name, $price, $description, $image, $writer, $color, $supplier, $publishers = []) {
//         parent::__construct($name, $price, $description, $image);
//         $this->writer = $writer;
//         $this->color = $color;
//         $this->supplier = $supplier;
//         $this->publishers = $publishers;
//     }

//     public function addPublisher($publisher) {
//         if (!empty($publisher)) {
//             $this->publishers[] = $publisher;
//         }
//     }

//     public function choosePublisher($index) {
//         return $this->publishers[$index] ?? null;
//     }

//     public function showPublishers() {
//         return $this->publishers;
//     }
// }





// class BabyCar extends Product {

//     public $age;
//     public $weight;
//     public $materials = [];
//     public $specialTax;

//     public function __construct($name, $price, $description, $image, $age, $weight, $specialTax, $materials = []) {
//         parent::__construct($name, $price, $description, $image);
//         $this->age = $age;
//         $this->weight = $weight;
//         $this->specialTax = $specialTax;
//         $this->materials = $materials;
//     }

//     public function addMaterial($material) {
//         if (!empty($material)) {
//             $this->materials[] = $material;
//         }
//     }

//     public function displayMaterials() {
//         return $this->materials;
//     }

//     public function calcPrice() {
//         return $this->price + $this->specialTax;
//     }
// }






// $book = new Book(
//     "Math Book",
//     50,
//     "Educational book",
//     "images/book.jpg",
//     "Ahmad",
//     "Blue",
//     "Noor",
//     ["Dar Al Kotob"]
// );

// $book->addPublisher("Modern Library");

// echo "Book Name: " . $book->name . "<br>";
// echo "Book Price: " . $book->calcPrice() . "<br>";

// echo "Publishers:<br>";
// foreach ($book->showPublishers() as $pub) {
//     echo "- " . $pub . "<br>";
// }


// echo "<hr>";

// $car = new BabyCar(
//     "Baby Car",
//     100,
//     "Safe car",
//     "images/car.jpg",
//     3,
//     10,
//     20,
//     ["plastic"]
// );

// $car->addMaterial("metal");

// echo "Car Name: " . $car->name . "<br>";
// echo "Final Price: " . $car->calcPrice() . "<br>";

// echo "Materials:<br>";
// foreach ($car->displayMaterials() as $mat) {
//     echo "- " . $mat . "<br>";
// }


class Dog {
    public function sound() {
        return "Bark";
    }
}

class Cat {
    public function sound() {
        return "Meow";
    }
}

$animals = [new Dog(), new Cat()];

foreach ($animals as $a) {
    echo $a->sound() . "<br>";
}