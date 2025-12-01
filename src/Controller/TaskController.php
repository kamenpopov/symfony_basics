<?php

namespace App\Controller;

use App\Entity\Task;
use App\Form\Type\TaskType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class TaskController extends AbstractController
{
    #[Route('/task', name: 'task_form')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $task = new Task();
        $task->setTask('Write a blog post');
        $task->setDueDate(new \DateTimeImmutable('tomorrow'));

        $dueDateRequired = random_int(1, 10) % 2 == 0;

        $form = $this->createForm(TaskType::class, $task, [
            'required_due_date' => $dueDateRequired
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $task = $form->getData();

            $entityManager->persist($task);
            $entityManager->flush();

            $this->addFlash('notice', "Successfully created a task!");

            return $this->redirectToRoute('task_success', ['task' => $task->getId()]);
        }

        return $this->render('task/index.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/done/{task}', name: 'task_success')]
    public function success(Task $task): Response {
        return $this->render('task/success.html.twig', ['task' => $task]);
    }
}
