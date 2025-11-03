<?php

namespace App\Controllers;

use App\Repositories\LearnerRepository;
use App\Models\Learner;

class LearnerController{

    public function index(){
        $learnerRepo = new LearnerRepository();
        $learners = $learnerRepo->getAllLearners();

        $template = 'learners';
        require_once '../src/Views/layout.phtml';
    }

    public function view() :void {
        $learnerRepo = new LearnerRepository();

        if (isset($_GET['id'])){
            $id = (int) $_GET['id'];
            $learner = $learnerRepo->getLearnerById($id);

            if ($learner) {
               $template = 'learner';
               require_once '../src/Views/layout.phtml'; 
            } 
        }
    }

    public function add() :void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $learnerRepo = new LearnerRepository();
            $prenom = $_POST['prenom'];
            $nom = $_POST['nom'];
            $email = $_POST['email'];
            $promo = isset($_POST['promo']) ? $_POST['promo'] : null;
            $competences = isset($_POST['competences']) ? explode(',', $_POST['competences']) : [];

            $learner = new Learner(null, $prenom, $nom, $email, $promo, $competences);
            $id = $learnerRepo->add($learner);

            header('Location: /learner/' . $id);
            exit;
        }
        $template = 'learner_add';
        require_once '../src/Views/layout.phtml';
    }

    public function modify() :void {
        $learnerRepo = new LearnerRepository();

        if (isset($_GET['id'])){

            $id = (int) $_GET['id'];
            $learner = $learnerRepo->getLearnerById($id);

            if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
            // modifie ou garde les anciennes infos si vide   
                $prenom = $_POST['prenom'] ?: $learner->getPrenom();
                $nom = $_POST['nom'] ?: $learner->getNom();
                $email = $_POST['email'] ?: $learner->getEmail();
                $promo = $_POST['promo'] ?: $learner->getPromo();
                $competences = $_POST['competences']
           ? array_map('trim', explode(',', $_POST['competences']))
           : $learner->getCompetences();

                $learner->setPrenom($prenom)
                        ->setNom($nom)
                        ->setEmail($email)
                        ->setPromo($promo)
                        ->setCompetences($competences);

                $learnerRepo->modify($learner);

                header('Location: /learner/' . $learner->getId());
                exit;
            }

            $template = 'learner_modify';
            require_once '../src/Views/layout.phtml'; 
        }
    }

    public function delete() :void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = (int) $_POST['id'] ?? 0;

            $learnerRepo = new LearnerRepository();
            $learnerRepo->deleteById($id);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true]);
            exit;
        }
}
}