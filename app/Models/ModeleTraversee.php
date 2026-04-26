<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleTraversee extends Model
{
    protected $table = 'traversee t';
    protected $primaryKey = 'notraversee';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
 
    protected $allowedFields = ['noliaison', 'nobateau', 'dateheuredepart', 'dateheurearrivee', 'clotureembarquement'];
 
    public function getQuantiteEnregistree()
    {
        return $this->join('reservation r', 't.notraversee = r.notraversee', 'inner')
      ->join('enregistrer e', 'r.noreservation = e.noreservation',  'inner')
      ->select('Sum(quantitereservee) as reservations')
      ->get()->getResult();
    }

    public function getLesTraverseesBateaux()
    {
        return $this->join('bateau b', 't.nobateau = b.nobateau', 'inner')
      ->select('date(dateheuredepart) as date ,noliaison, t.notraversee, hour(t.dateheuredepart) as heures, minute(t.dateheuredepart) as minutes, b.nom as bateau')
      ->get()->getResult();
    }
}