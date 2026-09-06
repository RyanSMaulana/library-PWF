<?php
    namespace Library;

    class DigitalBook extends Book {

        public function __construct($title, $author) {
        parent::__construct($title, $author);
        }

        public function download($Book, $Member) {
        return "Buku " . $Book->getTitle() . " didownload oleh " . $Member->getInfo();
        }

    }