<?php
    namespace Library;

    class Member {
            private $nama;
            private $NPM;

            public function __construct($nama, $NPM) {
                $this->nama = $nama;
                $this->NPM = $NPM;
            }

            public function getInfo() {
                return "member: " . $this->nama . " - " . $this->NPM;
            }
        }