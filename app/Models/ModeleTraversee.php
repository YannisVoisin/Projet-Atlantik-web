<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleTraversee extends Model
{
    protected $table = 'traversee t';
    protected $primaryKey = 'notraversee';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
 
    protected $allowedFields = ['noliaison', 'nobateau', 'DATEHEUREDEPART', 'dateheurearrivee', 'clotureembarquement'];
 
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

    public function getLesTarifsTraversees($notraversee)
    {
        return $this->join('tarifer ta', 't.NOLIAISON = ta.NOLIAISON', 'inner')
      ->join('type ty', 'ta.LETTRECATEGORIE = ty.LETTRECATEGORIE', 'inner')
      ->join('periode pe', 'ta.NOPERIODE = pe.NOPERIODE', 'inner')
      ->where('ta.NOTYPE = ty.NOTYPE AND DATE(t.DATEHEUREDEPART) >= pe.DATEDEBUT AND DATE(t.DATEHEUREARRIVEE) <= pe.DATEFIN AND t.NOTRAVERSEE = ' . $notraversee)
      ->select('ty.lettrecategorie as lettrecategorie, ty.notype as notype, libelle, tarif')
      ->get()->getResult();
    }
}