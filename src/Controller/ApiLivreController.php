<?php

namespace App\Controller;

use App\Model\Auteur;
use App\Entity\Livre as EntityLivre;
use App\Model\Livre;
use App\Repository\AuteurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiLivreController extends AbstractController
{
    private LivreRepository $livreRepository;
    private AuteurRepository $auteurRepistory;
    private SerializerInterface $serializer;
    private EntityManagerInterface $em;

    public function __construct(
        LivreRepository $livreRepository,
        AuteurRepository $auteurRepistory,
        SerializerInterface $serializer,
        EntityManagerInterface $em
    ){
        $this->livreRepository = $livreRepository;
        $this->auteurRepistory = $auteurRepistory;
        $this->serializer = $serializer;
        $this->em = $em;
    }

    // --- READ ALL ---
    #[Route('/api/livre', name: 'app_api_livre',methods:["GET"])]
    public function index(): JsonResponse
    {
        $livres = $this->livreRepository->findAll();
        if(!$livres){
            return new Response("Aucun livres existants",404);
        }

        $data = [];
        foreach($livres as $livre){
            $data[] = [
                "titre" => $livre->getTitre(),
                "annee" => $livre->getAnnee()
            ];
        }
        return $this->json($data);
    }

    // --- READ ONE ---
    #[Route('/api/livre/{id}',name: 'get_single_book',methods:["GET"])]
    public function getSingleBook($id){
        $livre = $this->livreRepository->find($id);
        if(!$livre){
            return new Response("Livre non trouvé",404);
        }
        $data = [
            "titre" => $livre->getTitre(),
            "annee" => $livre->getAnnee()
        ];
        return $this->json($data);
    }

    // --- CREATE ---
    #[Route('/api/livre', name: 'create_new_book',methods:["POST"])]
    public function createNewBook(Request $request){
        $livre = $this->serializer->deserialize($request->getContent(), Livre::class, 'json');
        if(!$livre->getTitre() || !$livre->getAnnee()){
            return new Response("Les informations du livre sont incomplètes",500);
        }
        $livreExistant = $this->livreRepository->findBy([
            "titre" => $livre->getTitre(),
            "annee"=> $livre->getAnnee()
        ]);
        if($livreExistant){
            return new Response("Le Livre existe déjà",500);
        }

        $myLivre = new EntityLivre();
        $myLivre->setTitre($livre->getTitre());
        $myLivre->setAnnee($livre->getAnnee());

        $auteur = $livre->getAuteur();
        if($auteur){
            if(!$auteur->getNom() || !$auteur->getPrenom()){
                return new Response("Les informations de l'auteur sont incomplètes",500);
            }
            $auteurEntity = $this->auteurRepistory->findOneBy([
                "nom" => $auteur->getNom(),
                "prenom" => $auteur->getPrenom()
            ]);
            if(!$auteurEntity){
                $auteurEntity = new \App\Entity\Auteur();
                $auteurEntity->setNom($auteur->getNom());
                $auteurEntity->setPrenom($auteur->getPrenom());
                $this->em->persist($auteurEntity);
                $this->em->flush();
            }
            $myLivre->setAuteur($auteurEntity);
        }

        $this->em->persist($myLivre);
        $this->em->flush();

        return new Response("Votre livre a bien été créé !",201);
    }

    // --- UPDATE ---
    #[Route('/api/livre/{id}', name: 'update_book', methods:["PUT","PATCH"])]
    public function updateBook(Request $request, int $id): Response
    {
        $livre = $this->livreRepository->find($id);
        if (!$livre) {
            return new Response("Livre non trouvé", 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['titre'])) {
            $livre->setTitre($data['titre']);
        }
        if (isset($data['annee'])) {
            $livre->setAnnee($data['annee']);
        }

        if (isset($data['auteur'])) {
            $auteurData = $data['auteur'];
            if (!isset($auteurData['nom']) || !isset($auteurData['prenom'])) {
                return new Response("Les informations de l'auteur sont incomplètes", 400);
            }
            $auteurEntity = $this->auteurRepistory->findOneBy([
                "nom" => $auteurData['nom'],
                "prenom" => $auteurData['prenom']
            ]);
            if (!$auteurEntity) {
                $auteurEntity = new \App\Entity\Auteur();
                $auteurEntity->setNom($auteurData['nom']);
                $auteurEntity->setPrenom($auteurData['prenom']);
                $this->em->persist($auteurEntity);
            }
            $livre->setAuteur($auteurEntity);
        }

        $this->em->flush();

        return $this->json(["message" => "Livre mis à jour avec succès"]);
    }

    // --- DELETE ---
    #[Route('/api/livre/{id}', name: 'delete_book', methods:["DELETE"])]
    public function deleteBook(int $id): Response
    {
        $livre = $this->livreRepository->find($id);
        if (!$livre) {
           $message = "Livre non trouve";
           $status = 404;
        } else {
            $this->em->remove($livre);
            $this->em->flush();
            $message = "Livre supprime avec succès";
            $status = 200;
        }

        

        return $this->json(["message" => $message],$status);
    }
}
