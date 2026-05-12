
<?php

class Library {
    private $books = [];

    public function addBook(Book $b) {
        $this->books[] = $b;
    }

    public function removeBook($author) {
        foreach ($this->books as $key => $book) {
            if ($book->getAuthor() === $author) {
                unset($this->books[$key]);
            }
        }
        $this->books = array_values($this->books);
    }

    public function listAll() {
        return $this->books;
    }
}