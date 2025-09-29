<?php

namespace App\Controller;

use App\Entity\Pokemon;
use App\Form\PokemonType;
use App\Repository\PokemonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[route('/pokemon')]
final class PokemonController extends AbstractController
{

    //ici j affiche ems pokemons
    #[Route('/', name:'pokemons', methods: ['GET'])]
    // j utilise pokemonRepository et je le met dans une varible
    public function index(PokemonRepository $pokemonRepo): Response
    {
      
        return $this->render('pokemon/index.html.twig', [
              //ici je recupere mes pokemons dans une variable
            'pokemons' => $pokemonRepo->findAll()
         
        ]);
    }

    //  afficher un seul pokemon
    #[Route('/show/{id}', name:'pokemon_show', methods: ['GET'])]
    public function show(PokemonRepository $pokemonRepository,int $id)
    {
        $pokemon = $pokemonRepository->findOneBy(['id' => $id]);

        return $this->render('pokemon/show.html.twig',[
            //ici je recupere un pokemon
            'pokemon' => $pokemon
        ]);

    }

    // ici on cree un nouveau pokemon
    #[route('/new', name:'pokemon_new', methods: ['GET' , 'POST'])]
    public function new(Request $request, EntityManagerInterface $emi){
        //je declare une instance 
        $pokemon = new Pokemon();

        $formPokemon = $this ->createForm(PokemonType::class, $pokemon);

        $formPokemon->handleRequest($request);

        // on fait une condition
        // si le formulaire est envoyee et correct
        if ($formPokemon->isSubmitted() && $formPokemon->isValid()){
            //donc ici je prepare les infos
            $emi->persist($pokemon);
            //donc ici j envoi les infos
            $emi->flush();
            $this->addFlash('success', 'Pokemon cree');

            // redirection vers nos pokemons o nutilisant le name de la Route
            return $this->redirectToRoute('pokemons');
        }

            // ici je renvoi les informations vers mon formulaire
        return $this->render('pokemon/new.html.twig',[
            'formPokemon' => $formPokemon
        ]);
    }
        // ici je fait l edit de mes pokemons
    #[route('/{id}/edit', name:'pokemon_edit', methods:['POST', 'GET'])]
        public function edit(Pokemon $pokemon, Request $request, EntityManagerInterface $emi) {
            $form = $this-> createForm(PokemonType::class, $pokemon);
            $form->handleRequest($request);
            if($form->isSubmitted() && $form->isValid())
                {
                    //ici j exute si tout est ok 
                    $emi->flush();
                    $this->addFlash('success', 'la modification a ete prise en compte');
                    //redirection vers la page principale
                    return $this->redirectToRoute('pokemons');
                }
            return $this->render('pokemon/edit.html.twig',[
                'form' => $form
            ]);
        }

    // supression de pokemon
    #[route('/delete/{id}', name: 'pokemon_delete', methods:['POST'])]
    public function delete(Request $request, $id, EntityManagerInterface $emi, Pokemon $pokemon)
    {
        if($this->isCsrfTokenValid('delete'.$id , $request->request->get('_token')))
        {   

            $emi->remove($pokemon);
            $emi->flush();
            $this->addFlash('success', 'votre pokemon a ete supprime');
            return $this->redirectToRoute('pokemons');
        }else{
            $this->addFlash('error', 'echecs de la suppresion');
        }
        //logique de suppresion
    }
    
}
