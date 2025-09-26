<?php

class Book
{
    public $title;
    public $id;
    public $author;
    public $status;

    function set_status($status)
    {
        $this->status = $status;
    }

    function get_status()
    {
        return $this->status;
    }
};

$books = [
    1 => [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'status' => ''
    ],
    2 => [
        'title' => '1984',
        'author' => 'George Orwell',
        'status' => ''
    ],
    3 => [
        'title' => 'Pride and Prejudice',
        'author' => 'Jane Austen',
        'status' => ''
    ]
];

function showAllBooks($books)
{
    foreach ($books as $id => $book) {
        displayBook($id, $book);
    }
};
function showABook($book)
{
    $id = readline("Enter book id: ");
    displayBook($id, $book[$id]);
};

function addBook(&$books)
{
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $books[] = ['title' => $title, 'author' => $author];
}

function deleteBook(&$books)
{
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayBook($id, $book)
{
    echo "ID: {$id} // Title: " . $book['title'] . " // Author: " . $book['author'] . "\n\n";
}

function set_status($books)
{
    $id = readline("Enter book ID you want to change status: ");
    $status = readline("Enter status: ");
    set_status($books[$status]);
};




echo "\n\nWelcome to the Library\n";

$continue = true;
do {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "6 - set status\n";
    echo "5 - quit\n\n";

    $choice = readline();

    switch ($choice) {
        case 1:
            showAllBooks($books);
            break;
        case 2:
            showABook($books);
            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 6:
            set_status($books);
            break;
        case 5:
            echo "Goodbye!\n";
            $continue = false;
            break;
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };
} while ($continue == true);
