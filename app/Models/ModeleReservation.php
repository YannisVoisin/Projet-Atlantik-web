<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleReservation extends Model
{
    protected $table = 'reservation r';
    protected $primaryKey = 'noreservation';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
 
    protected $allowedFields = ['notraversee', 'noclient', 'DATEHEURE', 'montanttotal', 'paye', 'modereglement'];
    
    public function getReservations($noclient)
    {
      return $this->join('traversee tr', 'r.notraversee = tr.notraversee', 'inner')
      ->join('liaison li', 'tr.noliaison = li.noliaison', 'inner')
      ->join('port p1', 'li.noport_depart = p1.noport', 'inner')
      ->join('port p2', 'li.noport_arrivee = p2.noport', 'inner')
      ->where('noclient =' . $noclient)
      ->select('noreservation, noclient, dateheure, p1.NOM as "por_depart", p2.NOM as "port_arrivee", dateheuredepart, montanttotal, paye')
      ->get()->getResult();
      
    }

}