<?php

namespace App\Repositories;
use App\Models\Learner;

class LearnerRepository{

    public function getAllLearners() : array {

        $pdo = \Database::getInstance();
        $query = $pdo->prepare('SELECT id, prenom, nom, email, promo, competences FROM apprenants');
        $query->execute();
        $rows = $query->fetchAll(\PDO::FETCH_ASSOC);

        $learners = [];
        foreach ($rows as $row) {
            $learners[] = $this->hydrate($row);
        }
        return $learners;
    }

    public function getLearnerById(int $id) : Learner {

        $pdo = \Database::getInstance();
        $query = $pdo->prepare('SELECT id, prenom, nom, email, promo, competences FROM apprenants WHERE id = :id');
        $query->execute(['id' => $id]);
        $data = $query->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            return $this->hydrate($data);
        }
    }

    public function add(Learner $learner) : int {

        $pdo = \Database::getInstance();
        $query = $pdo->prepare('INSERT INTO apprenants (prenom, nom, email, promo, competences) VALUES (:prenom, :nom, :email, :promo, :competences)');
        $query->execute([
            'prenom' => $learner->getPrenom(),
            'nom' => $learner->getNom(),
            'email' => $learner->getEmail(),
            'promo' => $learner->getPromo(),
            'competences' => json_encode($learner->getCompetences())
        ]);
        return (int)$pdo->lastInsertId();
    }

    public function modify(Learner $learner) : void {

        $pdo = \Database::getInstance();
        $query = $pdo->prepare('UPDATE apprenants SET prenom = :prenom, nom = :nom, email = :email, promo = :promo, competences = :competences WHERE id = :id');
        $query->execute([
            'id' => $learner->getId(),
            'prenom' => $learner->getPrenom(),
            'nom' => $learner->getNom(),
            'email' => $learner->getEmail(),
            'promo' => $learner->getPromo(),
            'competences' => json_encode($learner->getCompetences())
        ]);
    }

    public function deleteById(int $id) : void {

        $pdo = \Database::getInstance();
        $query = $pdo->prepare('DELETE FROM apprenants WHERE id = :id');
        $query->execute(['id' => $id]);
    }

    public function hydrate(array $data) : Learner {
        
        $learner = new Learner();
        $learner->setId($data['id']);
        $learner->setPrenom($data['prenom']);
        $learner->setNom($data['nom']);
        $learner->setEmail($data['email']);
        $learner->setPromo($data['promo']);

        if (isset($data['competences'])) {
            $c = $data['competences'];
            $decoded = json_decode($c, true);
            $learner->setCompetences($decoded !== null ? $decoded : $c);
        }
        return $learner;
    }
}
