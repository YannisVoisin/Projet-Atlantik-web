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

    public function getDate()
    {
      return $this->join('periode pe', 'ta.NOPERIODE = pe.NOPERIODE', 'inner')
      ->select('Distinct(pe.DATEDEBUT) as DATEDEBUT')
      ->get()->getResult();
    }

    public function getCategorie()
    {
      return $this->join('type ty', 'ta.LETTRECATEGORIE = ty.LETTRECATEGORIE', 'inner')
      ->join('categorie ca', 'ty.LETTRECATEGORIE = ca.LETTRECATEGORIE', 'inner')
      ->select('Distinct(ca.LETTRECATEGORIE) as LETTRECATEGORIE_CATEGORIE, ca.LIBELLE as LIBELLE_CATEGORIE')
      ->get()->getResult();
    }

    public function getType()
    {
      return $this->join('type ty', 'ta.LETTRECATEGORIE = ty.LETTRECATEGORIE', 'inner')
      ->select('Distinct(ty.LETTRECATEGORIE) as LETTRECATEGORIE_TYPE, ty.NOTYPE as NOTYPE, ty.LIBELLE as LIBELLE_TYPE')
      ->get()->getResult();
    }

    public function getTarif()
    {
      return $this->join('periode pe', 'ta.NOPERIODE = pe.NOPERIODE', 'inner')
      ->join('type ty', 'ta.LETTRECATEGORIE = ty.LETTRECATEGORIE', 'inner')
      ->join('categorie ca', 'ty.LETTRECATEGORIE = ca.LETTRECATEGORIE', 'inner')
      ->where('ta.NOTYPE = ty.NOTYPE')
      ->orderBy('DATEDEBUT')
      ->select('ca.LETTRECATEGORIE AS "LETTRECATEGORIE_CATEGORIE", ca.LIBELLE AS "LIBELLE_CATEGORIE", ty.LETTRECATEGORIE AS "LETTRECATEGORIE_TYPE", ty.NOTYPE as NOTYPE, ty.LIBELLE AS "LIBELLE_TYPE", DATEDEBUT, DATEFIN, TARIF')
      ->get()->getResult();
    }
}