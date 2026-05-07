<?php
namespace App\Controllers;
use App\Models\ModeleClient;
use App\Models\ModeleLiaison;
use App\Models\ModeleTarifs;
use App\Models\ModeleSecteur;
use App\Models\ModeleTraversee;
use App\Models\ModeleContenir;
use App\Models\ModeleCategorie;

class Visiteur extends BaseController
{
    public function Accueil()
    {
        return view('Templates/Header')
        . view('Visiteur/vue_Accueil')
        . view('Templates/Footer');
    }

    public function CreerCompte()
    { 
        helper(['form']);
        $data['TitreDeLaPage'] = 'Créer un Compte';
 
        if (!$this->request->is('post')) {
            return view('Templates/Header', $data) // Renvoi formulaire de connexion
            . view('Visiteur/vue_CreerCompteClient')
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
            . view('Visiteur/vue_CreerCompteClient') // Renvoi formulaire de connexion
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
        
 
        $modelClient = new ModeleClient(); // instanciation modèle
        $donnees['clientAjoute'] = $modelClient->insert($donneesAInserer);
        return view('Templates/Header')
            .view('Visiteur/vue_RapportCreerCompteClient', $donnees)
            .view('Templates/Footer');
    }

    public function seConnecter()
    {
        helper(['form']);
        $session = session();
 
        $data['TitreDeLaPage'] = 'Se connecter';
 

        if (!$this->request->is('post')) {
            return view('Templates/Header', $data) // Renvoi formulaire de connexion
            . view('Visiteur/vue_SeConnecter')
            . view('Templates/Footer');
        }
 
        $reglesValidation = [ // Régles de validation
            'txtmel' => 'required',
            'txtmotdepasse' => 'required',
        ];
        if (!$this->validate($reglesValidation)) {
            /* formulaire non validé */
            $data['TitreDeLaPage'] = "Saisie incorrecte";
            return view('Templates/Header', $data)
            . view('Visiteur/vue_SeConnecter') // Renvoi formulaire de connexion
            . view('Templates/Footer');
        }
        $mel = $this->request->getPost('txtmel');
        $MdP = $this->request->getPost('txtmotdepasse');
 
        $modeleClient = new ModeleClient(); // instanciation modèle
        $condition = ['mel'=>$mel,'motdepasse'=>$MdP];
        $clientRetourne = $modeleClient->where($condition)->first();
 
        if ($clientRetourne != null) {
            $session->set('NUMERO', $clientRetourne->NOCLIENT);
            $session->set('PRENOM', $clientRetourne->PRENOM);
            $session->set('NOM', $clientRetourne->NOM);
            $session->set('ADRESSE', $clientRetourne->ADRESSE);
            $session->set('CODEPOSTAL', $clientRetourne->CODEPOSTAL);
            $session->set('VILLE', $clientRetourne->VILLE);
            $data['mel'] = $clientRetourne->PRENOM . ' ' . $clientRetourne->NOM;
            echo view('Templates/Header', $data);
            echo view('Visiteur/vue_ConnexionReussie');
        } else {
            $data['TitreDeLaPage'] = "Identifiant ou/et Mot de passe inconnu(s)";
            return view('Templates/Header', $data)
            . view('Visiteur/vue_SeConnecter')
            . view('Templates/Footer');
        }
    }

    public function seDeconnecter()
    {
        session()->destroy();
        return redirect()->to('seconnecter');
    }

    public function liaisonParSecteur()
    {
        $donnees['TitreDeLaPage'] = 'Les Liaisons par secteurs';
        $modeleLiaison = new ModeleLiaison();
        $donnees['lesLiaisons'] = $modeleLiaison->getAllLiaisonsSecteurs();
        return view('Templates/Header')
            . view('Visiteur/vue_LiaisonParSecteur', $donnees)
            . view('Templates/Footer');
    }

    public function afficherLesTarifs($noliaison)
    {
        $modeleLiaison = new ModeleLiaison();
        $condition = ['noliaison'=>$noliaison];
        $LiaisonRetourne = $modeleLiaison->where($condition)->getAllLiaisonsSecteurs()[0];
        $modeleTarifs = new ModeleTarifs();
        $tarifRetourne = $modeleTarifs->where($condition)->getTarif();
        if($tarifRetourne != null)
        {
            $date = '2020-06-07';
            $condition = ['noliaison'=>$noliaison, 'DATEDEBUT >='=>$date];
            $donnees['TitreDeLaPage'] = 'Liaison ' . $noliaison . ' : ' . $LiaisonRetourne->nomport_depart . ' - ' . $LiaisonRetourne->nomport_arrivee . '';
            $donnees['Tarifs'] =  $tarifRetourne;
            $condition = ['DATEDEBUT >='=>$date];
            $donnees['Dates'] = $modeleTarifs->where($condition)->getDate();
            $donnees['Categorie'] = $modeleTarifs->getCategorie();
            $donnees['Type'] = $modeleTarifs->getType();

            return view('Templates/Header')
                . view('Visiteur/vue_AfficherTarifs', $donnees)
                . view('Templates/Footer');
        }else
        {
            $donnees['TitreDeLaPage'] = "Il n'y a pas de tarif pour cette liaison.";
            return view('Templates/Header')
                . view('Visiteur/vue_AfficherTarifs', $donnees)
                . view('Templates/Footer');
        }
        
    }

    public function afficherHorairesTraversees($suffix = null)
    {
        $modelesecteur = new ModeleSecteur();
        $data['Secteur'] = $modelesecteur->findAll();
        $data['infos'] = null;

        if(!$suffix)
        {
            $data['listeLiaison'] = null;
            return view('Templates/Header')
            . view('Visiteur/vue_AfficherHorairesTraversees', $data)
            . view('Templates/Footer');
        } else
        {
            $modeleLiaison = new ModeleLiaison();
            $condition = ['se.nom'=>$suffix];
            $data['listeLiaison'] = $modeleLiaison->where($condition)->getAllLiaisonsSecteurs();
            helper(['form']);

            if (!$this->request->is('post')) {
            return view('Templates/Header')
            . view('Visiteur/vue_AfficherHorairesTraversees', $data)
            . view('Templates/Footer');
            }
    
            $reglesValidation = [ // Régles de validation
                'liaison' => 'required',
                'date' => 'required|valid_date',
            ];
            if (!$this->validate($reglesValidation)) {
                /* formulaire non validé */
                $data['infos'] = "Tous les champs n'ont pas été remplies.";
                return view('Templates/Header')
                . view('Visiteur/vue_AfficherHorairesTraversees', $data)
                . view('Templates/Footer');
            }
            $noliaison = $this->request->getPost('liaison');
            $date = $this->request->getPost('date');

            $modeleContenir = new ModeleContenir();
            $modeleCategorie = new ModeleCategorie();
            $modeleTraversee = new ModeleTraversee();
            $CategorieRetourne = $modeleCategorie->findAll();
            $condition = ['noliaison'=>$noliaison,'date(dateheuredepart)'=>$date];
            $traverseeRetourne = $modeleTraversee->where($condition)->getLesTraverseesBateaux();
    
            if ($traverseeRetourne != null && $CategorieRetourne != null) {
                $data['infos'] = $modeleLiaison->where(['noliaison'=>$noliaison])->getAllLiaisonsSecteurs()[0]->nomport_depart . ' - ' . $modeleLiaison->where(['noliaison'=>$noliaison])->getAllLiaisonsSecteurs()[0]->nomport_arrivee;
                $data['date'] = $date;
                $data['Traversee'] = $traverseeRetourne;
                $data['Categorie'] = $CategorieRetourne;
                $data["Places"] = [];
                foreach($traverseeRetourne as $uneLigneT)
                {
                    foreach($CategorieRetourne as $uneLigneC)
                    {
                        $condition = ['t.notraversee'=>$uneLigneT->notraversee,'lettrecategorie'=>$uneLigneC->LETTRECATEGORIE];
                        $data["Places"]["" .$uneLigneT->notraversee. "" .$uneLigneC->LETTRECATEGORIE] = $modeleContenir->where($condition)->getCapaciteMaximale()[0]->capacitemax - $modeleTraversee->where($condition)->getQuantiteEnregistree()[0]->reservations;
                    }
                }
                return view('Templates/Header')
                . view('Visiteur/vue_AfficherHorairesTraversees', $data)
                . view('Templates/Footer');
            } else {
                $data['infos'] = "Pas de traversées pour cette date.";
                return view('Templates/Header')
                . view('Visiteur/vue_AfficherHorairesTraversees', $data)
                . view('Templates/Footer');
            }
        }
    }
}