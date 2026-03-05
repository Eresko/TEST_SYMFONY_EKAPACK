<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;
use App\Entity\Customer;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $categories = ['Электроника', 'Одежда', 'Книги', 'Игрушки'];

        // Создание товаров
        for ($i=0; $i<50; $i++) {
            $product = new Product();
            $product->setName($faker->words(3, true));
            $product->setSku($faker->unique()->bothify('??-#####'));
            $product->setPrice($faker->randomFloat(2, 5, 500));
            $product->setStockQuantity($faker->numberBetween(0, 100));
            $product->setCategory($faker->randomElement($categories));

            $manager->persist($product);
        }

        // Создание клиентов
        for ($i=0; $i<20; $i++) {
            $customer = new Customer();
            $customer->setName($faker->name);
            $customer->setEmail($faker->unique()->safeEmail);
            $customer->setPhone($faker->phoneNumber);

            $manager->persist($customer);
        }

        $manager->flush();
    }
}