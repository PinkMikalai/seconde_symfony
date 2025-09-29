<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/article')]
final class ArticleController extends AbstractController
{
        ////ici j affiche tous mes articles
    #[Route('/', name:'articles', methods:['GET'])]
    public function index(ArticleRepository $articleRepo): Response
    {
        return $this->render('article/index.html.twig',[
            'articles'=> $articleRepo->findAll()
        ]);
    }

    // ici j affiche un seul article

    #[Route('/show/{id}', name:'article_show', methods:['GET'])]
    public function show(ArticleRepository $articleRepo, int $id)
        {
            $article = $articleRepo->findOneBy(['id' => $id]);
            
            return $this->render('/article/show.html.twig', [
                'article' => $article
            ]);
        }

    //ici on cree un article
    #[Route('/new', name:'article_new', methods:['POST','GET'])]
    public function new(Request $request, EntityManagerInterface $emi)
    {   
        // je declare une instance
        $article = new Article();
        $formArticle = $this->createForm(ArticleType::class, $article);
        $formArticle->handleRequest($request);
        
        if ($formArticle->isSubmitted() && $formArticle->isValid())
        {
            //je prepare 
            $emi->persist($article);

            // je cree
            $emi->flush();
            return $this->redirectToRoute('articles');
        }
        
        // ici je renvoi les informations vers mon formulaire
        return $this->render('/article/new.html.twig', [
            'formArticle' => $formArticle
        ]);
    }

    // ici je fait updated
    #[Route('/{id}/edit', name:'article_edit', methods:['POST', 'GET'])]
    public function edit(Request $request, EntityManagerInterface $emi,Article $article)
        {
            $formEdit = $this-> createForm(ArticleType::class, $article);
            $formEdit->handleRequest($request);
            
            if($formEdit->isSubmitted() && $formEdit->isValid())
                {
                    $date = new DateTimeImmutable();
                    //ici j execute si tout est ok 
                    $article->setUpdatedAt($date);
                    $emi->flush();
                    return $this->redirectToRoute('articles');
                }
            return $this->render('/article/edit.html.twig',[
                
                'formEdit' => $formEdit
            ]);
        }

    // supression de article
    #[route('/delete/{id}', name: 'article_delete', methods:['POST'])]
    public function delete(Request $request, $id, EntityManagerInterface $emi, Article $article)
    {
        if($this->isCsrfTokenValid('delete'.$id , $request->request->get('_token')))
        {   
            $emi->remove($article);
            $emi->flush();
            return $this->redirectToRoute('articles');
        }
    }   
}
