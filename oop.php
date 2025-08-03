<?php
class Book
{
    // Private properties
    private $title;
    private $availableCopies;

    // Constructor
    public function __construct($title, $availableCopies)
    {
        $this->title           = $title;
        $this->availableCopies = $availableCopies;
    }

    // Method
    public function getTitle()
    {
        return $this->title;
    }

    // Method
    public function getAvailableCopies()
    {
        return $this->availableCopies;
    }

    // Method
    public function borrowBook()
    {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            return true;
        }
        return false;
    }

    // Method to return a book
    public function returnBook()
    {
        $this->availableCopies++;
    }
}

class Member
{
    // Private property
    private $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }

    public function borrowBook($book)
    {
        if ($book->borrowBook()) {
        } else {
        }
    }

    public function returnBook($book)
    {
        $book->returnBook();
    }
}

$book1 = new Book('The Great Gatsby', 5);
$book2 = new Book('To Kill a Mockingbird', 3);

$member1 = new Member('John Doe');
$member2 = new Member('Jane Smith');

$member1->borrowBook($book1);
$member2->borrowBook($book2);

echo "Available Copies of '{$book1->getTitle()}': {$book1->getAvailableCopies()}\n";
echo "Available Copies of '{$book2->getTitle()}': {$book2->getAvailableCopies()}\n";
