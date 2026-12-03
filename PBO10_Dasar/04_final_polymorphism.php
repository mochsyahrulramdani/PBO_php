<?php
class Hewan {
    final public function bernapas() {
        echo "Hewan membutuhkan oksigen.<br>";
    }
    public function suara() { echo "Suara hewan.<br>"; }
}
class Kucing extends Hewan {
    public function suara() { echo "Meong!<br>"; }
}
class Anjing extends Hewan {
    public function suara() { echo "Guk guk!<br>"; }
}
class Ayam extends Hewan {
    public function suara() { echo "Kukuruyuk!<br>"; }
}

class Sapi extends Hewan
{
    public function suara()
    {
        echo "Moooo!<br>";
    }
}

function tampilkan(Hewan $objek) {
    $objek->bernapas();
    $objek->suara();
    echo "<hr>";
}
tampilkan(new Kucing());
tampilkan(new Anjing());
tampilkan(new Ayam());
tampilkan(new Sapi());
