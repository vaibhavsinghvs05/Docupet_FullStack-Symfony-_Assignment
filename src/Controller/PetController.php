<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\Pet;
use App\Form\PetType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PetController extends AbstractController
{
    #[Route('/register', name: 'app_pet_register')]
    public function register(Request $request, EntityManagerInterface $em): Response
    {
        $pet = new Pet();
        $form = $this->createForm(PetType::class, $pet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            if ($pet->getCreatedAt() === null) {
                $pet->setCreatedAt(new \DateTimeImmutable());
            }

            $dangerousBreeds = ['pitbull', 'mastiff'];
            $breed = (string) $pet->getBreed();
            if ($breed !== '' && in_array(strtolower(trim($breed)), $dangerousBreeds, true)) {
                $pet->setIsDangerous(true);
            }

            $em->persist($pet);
            $em->flush();

            $this->addFlash('success', 'Pet registered successfully.');

            return $this->redirectToRoute('app_pet_summary', ['id' => $pet->getId()]);
        }

        return $this->render('pet/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/pet/{id}', name: 'app_pet_summary')]
    public function summary(int $id, EntityManagerInterface $em): Response
    {
        $pet = $em->getRepository(Pet::class)->find($id);

        if (!$pet) {
            throw $this->createNotFoundException('Pet not found');
        }

        $age = $pet->getDob() instanceof \DateTimeInterface
            ? (new \DateTimeImmutable())->diff($pet->getDob())->y
            : $pet->getApproxAge();

        return $this->render('pet/summary.html.twig', [
            'pet' => $pet,
            'age' => $age,
        ]);
    }
}
