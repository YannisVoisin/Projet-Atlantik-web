<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleTarifs extends Model
{
    protected $table = 'tarifer ta';
    protected $primaryKey = ['noperiode', 'lettrecategorie', 'notype', 'noliaison'];
    protected $useAutoIncrement = false;
    protected $returnType = 'object';
 
    protected $allowedFields = ['tarif'];

    public function getTarif()
    {
      return $this->join('periode pe', 'ta.NOPERIODE = pe.NOPERIODE', 'inner')
      ->join('type ty', 'ta.LETTRECATEGORIE = ty.LETTRECATEGORIE', 'inner')
      ->join('categorie ca', 'ty.LETTRECATEGORIE = ca.LETTRECATEGORIE', 'inner')
      ->where('ta.NOTYPE = ty.NOTYPE')
      ->select('ca.LETTRECATEGORIE AS "LETTRECATEGORIE_CATEGORIE", ca.LIBELLE AS "LIBELLE_CATEGORIE", ty.LETTRECATEGORIE AS "LETTRECATEGORIE_TYPE", ty.NOTYPE, ty.LIBELLE AS "LIBELLE_TYPE", DATEDEBUT, DATEFIN, TARIF')
      ->get()->getResult();
    }
}