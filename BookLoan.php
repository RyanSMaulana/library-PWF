<?php
    namespace Library;

    class BookLoan {
            public function bookLending($book, $member) {
                $book->borrow();
                return $book->getTitle() . " berhasil dipinjam oleh " . $member->getInfo();
            }

            public function bookReturn($book, $member) {
                $book->returnBook();
                return $book->getTitle() . " dikembalikan oleh " . $member->getInfo();
            }
        }