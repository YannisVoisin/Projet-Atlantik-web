<?php
namespace App\Controllers;
use App\Models\ModeleClient;
use App\Models\ModeleLiaison;
use App\Models\ModeleTarifs;
use App\Models\ModeleSecteur;
use App\Models\ModeleTraversee;
use App\Models\ModeleContenir;
use App\Models\ModeleCategorie;
use App\Models\ModeleReservation;
use App\Models\ModeleEnregistrer;

class Client extends BaseController
{
    public function CompteRendueReservation()
    {
        return view('Templates/Header')
        . view('Client/vue_Accueil')
        . view('Templates/Footer');
    }

    public function reserverTraversee($noliaison, $notraversee)
    {
        helper(['form']);
        $session = session();
        $data['infos'] = null;
        $modeleTraversee = new ModeleTraversee();
        $condition = ['notraversee'=>$notraversee];
        $traverseeRetourne = $modeleTraversee->where($condition)->first();
        $data['noliaison'] = $noliaison;
        $data['notraversee'] = $notraversee;
        $data['dateheure'] = $traverseeRetourne->DATEHEUREDEPART;

        $data['TraverseeTarifs'] = $modeleTraversee->getLesTarifsTraversees($notraversee);

            if (!$this->request->is('post')) {
        return view('Templates/Header') // Renvoi formulaire de connexion
        . view('Client/vue_ReserverTraversee', $data)
        . view('Templates/Footer');
        }
 
        $reglesValidation = [];
        foreach($data['TraverseeTarifs'] as $uneLigne)
        {
            $reglesValidation['txt' . $uneLigne->lettrecategorie . $uneLigne->notype] = 'numeric|permit_empty';
        }
        if (!$this->validate($reglesValidation)) {
            $data['infos'] = "Saisie incorrecte";
            return view('Templates/Header')
            . view('Client/vue_ReserverTraversee', $data)
            . view('Templates/Footer');
        }

        $auMoinsUnChampRemplie = false;
        $data['montanttotal'] = 0;
        foreach($data['TraverseeTarifs'] as $uneLigne)
        {
            if($this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype) != null)
            {
                $auMoinsUnChampRemplie = true;
                $data['montanttotal'] += $uneLigne->tarif;
            }
        }
        
        if(!$auMoinsUnChampRemplie)
        {
            $data['infos'] = "Aucune infos n'a été remplies";
            return view('Templates/Header')
                . view('Client/vue_ReserverTraversee', $data)
                . view('Templates/Footer');
        } else if(!$session->get('NOM'))
        {
            $data['infos'] = 'Vous devez vous connecter pour payer';
            return view('Templates/Header')
                . view('Client/vue_ReserverTraversee', $data)
                . view('Templates/Footer');
        } else
        {
            $donneesAInserer2 = array(
                'notraversee' => $notraversee,
                'noclient' => $session->get('NUMERO'),
                'DATEHEURE' => date("Y-m-d H:i:s"),
                'montanttotal' => $data['montanttotal'],
                'paye' => 1,
                'modereglement' => 'Carte Bancaire',
            );
            $modeleReservation = new ModeleReservation();
            $data['noreservation'] = $modeleReservation->insert($donneesAInserer2);
            $modeleEnregistrer = new ModeleEnregistrer();

            //$niveau = 0;
            $data['donneesAInserer'] = array();
            $tab = array();

            foreach($data['TraverseeTarifs'] as $uneLigne)
            {
                if($this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype) != null)
                {
                    $tab = array(
                        'noreservation' => $data['noreservation'],
                        'lettrecategorie' => $uneLigne->lettrecategorie,
                        'notype' => $uneLigne->notype,
                        'quantitereservee' => $this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype),
                        'quantiteembarquee' => 0,
                        );
                    $auMoinsUnChampRemplie = true;
                    $data['donneesAInserer'][$uneLigne->lettrecategorie . $uneLigne->notype] = $this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype);
                    $data['insertion'] = $modeleEnregistrer->insert($tab);
                    //$niveau += 1;
                } else{
                    $data['donneesAInserer'][$uneLigne->lettrecategorie . $uneLigne->notype] = null;
                }
            }

            return view('Templates/Header')
                . view('Client/vue_CompteRendueReservation', $data)
                . view('Templates/Footer');
        }
    }

    public function modifierCompte()
    { 
        helper(['form']);
        $session = session();
        $data['TitreDeLaPage'] = 'Modifier les informations du compte';
        $modelClient = new ModeleClient(); // instanciation modèle
 
        if (!$this->request->is('post')) {
            $data['clientRetourne'] = $modelClient->where(['noclient'=>$session->get('NUMERO')])->first();
            return view('Templates/Header', $data) // Renvoi formulaire de connexion
            . view('Client/vue_ModifierCompteClient')
            . view('Templates/Footer');
        }
 
        $reglesValidation = [ // Régles de validation
            'txtnom' => 'required|alpha_numeric|max_length[60]',
            'txtprenom' => 'required|alpha_numeric|max_length[60]',
            'txtadresse' => 'required|string|max_length[128]',
            'txtcodepostale' => 'required|integer',
            'txtville' => 'required|string|max_length[80]',
            'txttelephonefixe' => 'permit_empty|integer|max_length[16]',
            'txttelephoneportable' => 'permit_empty|integer|max_length[16]',
            'txtmel' => 'required|valid_email|max_length[80]',
            'txtmotdepasse' => 'required|string|max_length[80]',
            
        ];
        if (!$this->validate($reglesValidation)) {
            /* formulaire non validé */
            $data['TitreDeLaPage'] = "Saisie incorrecte";
            return view('Templates/Header', $data)
            . view('Client/vue_ModifierCompteClient') // Renvoi formulaire de connexion
            . view('Templates/Footer');
        }

        $donneesAInserer = array(
            'nom' => $this->request->getPost('txtnom'),
            'prenom' => $this->request->getPost('txtprenom'),
            'adresse' => $this->request->getPost('txtadresse'),
            'codepostal' => $this->request->getPost('txtcodepostale'),
            'ville' => $this->request->getPost('txtville'),
            'telephonefixe' => $this->request->getPost('txttelephonefixe'),
            'telephonemobile' => $this->request->getPost('txttelephonemobile'),
            'mel' => $this->request->getPost('txtmel'),
            'motdepasse' => $this->request->getPost('txtmotdepasse'),
        );
        
 
        $donnees['clientAjoute'] = $modelClient->update($session->get('NUMERO'), $donneesAInserer);
        return view('Templates/Header')
            .view('Client/vue_RapportModifierCompteClient', $donnees)
            .view('Templates/Footer');
    }

    public function historiqueReservation($nopagination)
    {
        $session = session();
        $modeleReservation = new ModeleReservation();
        $listereservation = $modeleReservation->getReservations($session->get('NUMERO'));
        $i = 0;
        if($listereservation[0] != null)
        {
            $data['nombrepagination'] = 1;
            foreach($listereservation as $uneLigne)
            {
                $i+= 1;
                if($i % 4 == 0)
                {
                    $data['nombrepagination'] += 1;
                }
            }
        }

        $i = 0;
        $j = 0;
        $data['listeretourne'] = [];
        foreach($listereservation as $uneLigne)
        {
            $i+=1;
            if($i<= 4 * $nopagination && $i> 4 * ($nopagination - 1))
            {
                $j+=1;
                $data['listeretourne'][$j] = $uneLigne;
            }
        }
        return view('Templates/Header')
            .view('Client/vue_AfficherHistoriqueReservations', $data)
            .view('Templates/Footer');
    }

    public function seDeconnecter()
    {
        session()->destroy();
        return redirect()->to('seconnecter');
    }
}
?>