<?php
class Article{
    public $titre;
    public $contenu;

    public function afficher(){
        return "Titre :" .$this->titre ."-contenu :".$this->contenu;
    }
}