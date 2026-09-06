<?php
    namespace Library;

    class Book {   
            protected $title;
            protected $author;
            protected $status;

            public function __construct($title, $author) {
                $this->title = $title;
                $this->author = $author;
                $this->status = "tersedia";
            }

            public function getTitle() {
                return $this->title;
            }

            public function getInfo() {
                return $this->title . " - " . $this->author . " (". $this->status . ")";
            }

            public function borrow() {
                $this->status = "dipinjam";
            }

            public function returnBook() {
                $this->status = "tersedia";
            }
        }