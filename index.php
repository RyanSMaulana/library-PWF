<?php
    require_once 'Book.php';
    require_once 'DigitalBook.php';
    require_once 'Member.php';
    require_once 'BookLoan.php';

    use Library\Book;
    use Library\Member;
    use Library\DigitalBook;
    use Library\BookLoan;

    $book1 = new Book(
        "buku Pembelajaran Web", "Budi"
    );

    $digibook1 = new DigitalBook (
        "buku pembelajaran AI", "Andi"
    );

    $member1 = new Member(
        "Apri", "241042"
    );

    $BookLoan1 = new BookLoan();

    echo $book1->getInfo(). PHP_EOL;
    echo $digibook1->getInfo(). PHP_EOL;
    echo $member1->getInfo(). PHP_EOL;
    echo "--------------------------------". PHP_EOL;
    echo $BookLoan1->bookLending($book1, $member1). PHP_EOL;
    echo "--------------------------------". PHP_EOL;
    echo $book1->getInfo(). PHP_EOL;
    echo "--------------------------------". PHP_EOL;
    echo $BookLoan1->bookReturn($book1, $member1). PHP_EOL;
    echo "--------------------------------". PHP_EOL;
    echo $book1->getInfo(). PHP_EOL;
    echo "--------------------------------". PHP_EOL;
    echo $digibook1->download($digibook1, $member1);