<?php declare(strict_types=1);
// class for books 
class Book{
     public $title;
     public $author;
     public $catagory;
     public $isAvailable;
     public $bookId;

// construct special php function 
     public function __construct ($title, $author,$catagory,$isAvailable = true,$bookId= null){
        $this -> title = $title;
        $this -> author = $author;
        $this -> catagory = $catagory;
        $this -> isAvailable = $isAvailable;
        $this -> bookId = $bookId ?? "B" . rand(10000, 99999); // seeing if i can get the book id to be a randomly generated number instead of fixed number , just because why not 
     }

     // forgot these first time round and threw so many errors 
     function getTitle(){
        return $this-> title;
     }
     function getAuthor(){
        return $this->author;
     }
     function getBookId(){
        return $this ->bookId;
     }
     function getCatagory(){
        return $this ->catagory;
     }
     function isAvailable(){
        return $this-> isAvailable;
     }

     function setAvailability($status): void {
        $this->isAvailable= $status;
     }
}
class Library {
    public array $books = []; // hold book objects in an array

    public function addBook($book) { // function for adding new books 
        $this -> books[] = $book; // append new book to list
    }

    function removeBooks($bookId){ // removes a book from the origional array if the id number matches 
    foreach ($this -> books as $index => $book){
        if($book ->getBookId()===$bookId){
            unset($this ->books[$index]);
            return true;
        }
    }
return false;
}

function searchBook($keyword){ // use a keyword to search the books by title or author , all matches should then be returned with results
    $results =[];
    foreach ($this ->books as $book){
        if (stripos($book -> getTitle(), $keyword)!== false|| // stripos is a case sensitive search
        stripos($book ->getAuthor(), $keyword)!== false){
            $results[] = $book; // results returned as an array :)
        }
    }
return $results;
}

function borrowBook($bookId){
    foreach ($this -> books as $book){
        if($book -> getBookId()===$bookId){
            if($book -> isAvailable()){
                $book -> setAvailability(false); // shows the book as unavailable / borrowed
                return true;
            } else{
                return "Already out on loan";
            }
        }
    }
    return "No book found by that name/Id";
}

// dont forget to keep it in the scope of the library function or i get that annoying error

function returnBook($bookId){
    foreach ($this -> books as $book){
        if($book->getBookId()===$bookId){
            $book->setAvailability(true);// mark book as available again as it has been returned , unlike many of my own library books 20yrs on 
            return true;
        }
    }
    return "No book found by that name/Id";
}
// requested in brief, display all books 
}// had errors , turns out it was inside the class, needs to be global 
function displayBook(Book $book) {
    echo "{$book->getTitle()} by {$book->getAuthor()} [{$book->getBookId()}] - ";
    echo $book->isAvailable() ? "Available" : "Borrowed";
    echo PHP_EOL;
}
function displayAllBooks(Library $library){
    foreach ($library->books as $book) {
        displayBook($book);
    }
}

$library = new Library(); // tried to make this work withought having anywhere to display everything , numpty 

$book1 = new book("Phantasma", "Kaylie Smith", "Dark romance",true);
$book2 = new book("The great Gatsby", "F.Scott Fitzgerald", "Tragedy", true);
$book3 = new book("1984", "George Orwell", "Dystopia");
$book4 = new Book("To Kill a Mockingbird", "Harper Lee", "Classic");
$book5 = new Book("Pride and Prejudice", "Jane Austen", "Romance");
$book6 = new Book("The Catcher in the Rye", "J.D. Salinger", "Coming-of-age");
$book7 = new Book("The Hobbit", "J.R.R. Tolkien", "Fantasy");
$book8 = new Book("Moby-Dick", "Herman Melville", "Adventure");
$book9 = new Book("Brave New World", "Aldous Huxley", "Dystopia");
$book10 = new Book("Jane Eyre", "Charlotte Brontë", "Gothic Romance");
$book11 = new Book("The Chronicles of Narnia", "C.S. Lewis", "Fantasy");
$book12 = new Book("Frankenstein", "Mary Shelley", "Horror");
$book13 = new Book("The Picture of Dorian Gray", "Oscar Wilde", "Philosophical Fiction");
$book14 = new Book("Dracula", "Bram Stoker", "Horror", true);
$book15 = new Book("The Odyssey", "Homer", "Epic Poetry");

foreach ([$book1,$book2,$book3,$book4,$book5,$book6,$book7,$book8,$book9,$book10,$book11,$book12,$book13,$book14,$book15] as $book) {
    $library->addBook($book);
}
displayAllBooks($library);

// we got their in the end , lets see if this actually works bellow 
echo PHP_EOL . "Borrowing '{$book3->getTitle()}'..." . PHP_EOL;
$result = $library->borrowBook($book3->getBookId());
echo is_bool($result) && $result ? "Borrowed successfully!" : $result;
echo PHP_EOL;

echo "Returning '{$book3->getTitle()}'..." . PHP_EOL;
$result = $library->returnBook($book3->getBookId());
echo is_bool($result) && $result ? "Returned successfully!" : $result;
echo PHP_EOL;

// Display all books again to show updated availability 
echo PHP_EOL . "Updated Library State:" . PHP_EOL;
displayAllBooks($library);
// update , works but looks awful , will work on layout and usability 