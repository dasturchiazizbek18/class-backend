
    <?php

    class Book {
        private $title;
        private $author;
        private $year;
        private $page;

        public function __construct($title, $author, $year, $page) {
            $this->title = $title;
            $this->author = $author;
            $this->year = $year;
            $this->page = $page;
        }

        public function getSummary() {
            return "<b>{$this->title}</b> - {$this->author} ({$this->year}-yil)";
        }

        public function getAuthor() {
            return $this->author;
        }
    }   