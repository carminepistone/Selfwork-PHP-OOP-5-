<?php

abstract class Categoria{

abstract public function getMyCategory();
  
}


class Attualità extends Categoria {

    public function getMyCategory()
    {
        return "News \n";
    }
}


class Sport extends Categoria {

    public function getMyCategory()
    {
        return "Sport \n";
    }
}


class Gossip extends Categoria {

    public function getMyCategory()
    {
        return "Gossip \n";
    }
}

class Storia extends Categoria {

    public function getMyCategory()
    {
        return "Storia \n";
    }
}


// $storia = new Storia();
// echo $storia->getMyCategory();

// $attualità = new Attualità();
// echo $attualità->getMyCategory();





