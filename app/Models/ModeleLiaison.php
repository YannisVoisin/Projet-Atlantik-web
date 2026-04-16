<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleLiaison extends Model
{
    protected $table = 'liaison li';
    protected $primaryKey = 'noliaison';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
 
    protected $allowedFields = ['noport_depart', 'nosecteur', 'noport_arrivee', 'distance'];
 
    public function getAllLiaisonsSecteurs()
    {
        return $this->join('port po1', 'li.noport_depart = po1.noport', 'inner')
      ->join('port po2', 'li.noport_depart = po2.noport',  'inner')
      ->join('secteur se', 'li.nosecteur = se.nosecteur',  'inner')
      ->select('se.nom as nomsecteur, noliaison, distance, po1.nom as nomport_depart, po2.nom as nomport_arrivee')
      ->get()->getResult();
    }

    public function getUneLiaison()
    {
        return $this->join('port po1', 'li.noport_depart = po1.noport', 'inner')
      ->join('port po2', 'li.noport_arrivee = po2.noport',  'inner')
      ->select('noliaison, po1.nom as nomport_depart, po2.nom as nomport_arrivee')
      ->get()->getResult();
    }
}