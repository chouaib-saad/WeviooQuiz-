<?php

namespace App\Controller;

use App\Entity\AffectUserQuiz;
use App\Entity\Langages;
use App\Entity\Question;
use App\Entity\Quiz;
use App\Entity\QuizQuestion;
use App\Entity\User;
use App\Entity\UserQuiz;
use App\Enum\UserRole;
use App\Repository\AffectUserQuizRepository;
use App\Repository\QuestionRepository;
use App\Repository\QuizQuestionRepository;
use App\Repository\QuizRepository;
use App\Repository\UserQuizRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ActionsController extends AbstractController
{
    #[Route('/actions', name: 'app_actions')]
    public function index(): Response
    {
        return $this->render('actions/index.html.twig', [
            'controller_name' => 'ActionsController',
        ]);
    }

    #[Route('/actions/stats', name: 'app_actions_stats', methods: ['POST'])]
    public function stats(
        EntityManagerInterface $em,
        Request $request,
        UserRepository $userRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['role'], $data['id'])) {
            return $this->json(['error' => 'role et id sont requis'], 400);
        }

        $userRole = UserRole::tryFrom($data['role']);
        if (!$userRole) {
            return $this->json(['error' => 'Rôle non valide'], 400);
        }

        $userId = $data['id'];
        $user   = $userRepository->find($userId);
        if (!$user) {
            return $this->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        switch ($userRole) {
            case UserRole::ROLE_ADMIN:
                $stats = [
                    'langages_count'           => $em->getRepository(Langages::class)->count([]),
                    'users_count'              => $em->getRepository(User::class)->count([]),
                    'questions_count'          => $em->getRepository(Question::class)->count([]),
                    'quizzes_count'            => $em->getRepository(Quiz::class)->count([]),
                    'user_quiz_attempts_count' => $em->getRepository(UserQuiz::class)->count([]),
                    'assigned_quizzes_count'   => $em->getRepository(AffectUserQuiz::class)->count([]),
                ];
                break;

            case UserRole::ROLE_USER:
            case UserRole::ROLE_RH_MANAGER:
            case UserRole::ROLE_TEAM_MANAGER:
                $stats = [
                    'langages_count'             => $em->getRepository(Langages::class)->count([]),
                    'assigned_quizzes_count'     => $em->getRepository(AffectUserQuiz::class)->count(['user' => $userId]),
                    'completed_quizzes_count'    => $em->getRepository(AffectUserQuiz::class)->count([
                                                        'user'   => $userId,
                                                        'status' => 'completed',
                                                    ]),
                    'pending_quizzes_count'      => $em->getRepository(AffectUserQuiz::class)->count([
                                                        'user'   => $userId,
                                                        'status' => 'pending',
                                                    ]),
                    'total_quiz_attempts'        => $em->getRepository(UserQuiz::class)->count(['user' => $userId]),
                    'average_score'              => round($em->getRepository(UserQuiz::class)
                                                        ->createQueryBuilder('uq')
                                                        ->select('AVG(uq.scorePoints)')
                                                        ->where('uq.user = :user')
                                                        ->setParameter('user', $userId)
                                                        ->getQuery()
                                                        ->getSingleScalarResult() ?? 0, 2),
                    'best_score'                 => $em->getRepository(UserQuiz::class)
                                                        ->createQueryBuilder('uq')
                                                        ->select('MAX(uq.scorePoints)')
                                                        ->where('uq.user = :user')
                                                        ->setParameter('user', $userId)
                                                        ->getQuery()
                                                        ->getSingleScalarResult(),
                ];

                // dernière tentative
                $lastAttempt = $em->getRepository(UserQuiz::class)->findOneBy(
                    ['user' => $userId],
                    ['dateCreation' => 'DESC']
                );
                if ($lastAttempt) {
                    $quiz          = $lastAttempt->getQuiz();
                    $quizQuestions = $em->getRepository(QuizQuestion::class)->findBy(['quiz' => $quiz]);
                    $questions = [];

                    foreach ($quizQuestions as $qq) {
                        $q    = $qq->getQuestion();
                        $lang = $q->getLanguage();
                        $questions[] = [
                            'id'            => $q->getId(),
                            'question'      => $q->getQuestion(),
                            'options'       => $q->getOptions(),
                            'correctAnswer' => $q->getCorrectAnswer(),
                            'difficulty'    => $q->getDifficulty(),
                            'points'        => $q->getPoints(),
                            'time'          => $q->getTime(),
                            'language'      => $lang ? [
                                'id'    => $lang->getId(),
                                'nom'   => $lang->getNom(),
                                'icon'  => $lang->getIcon(),
                                'color' => $lang->getColor(),
                            ] : null,
                        ];
                    }

                    $stats['last_attempt'] = [
                        'id'             => $lastAttempt->getId(),
                        'user'           => $lastAttempt->getUser(),
                        'userAnswer'     => $lastAttempt->getUserAnswer(),
                        'quiz'           => $quiz,
                        'questions'      => $questions,
                        'scorePoints'    => $lastAttempt->getScorePoints(),
                        'correctAnswers' => $lastAttempt->getCorrectAnswers(),
                        'dateCreation'   => $lastAttempt->getDateCreation(),
                    ];
                }

                // quizzes complétés ce mois-ci
                $stats['quizzes_completed_this_month'] = $em->getRepository(AffectUserQuiz::class)
                    ->createQueryBuilder('auq')
                    ->select('COUNT(auq.id)')
                    ->where('auq.user = :user')
                    ->andWhere('auq.status = :status')
                    ->andWhere('auq.dateAffectation BETWEEN :start AND :end')
                    ->setParameter('user', $userId)
                    ->setParameter('status', 'completed')
                    ->setParameter('start', new \DateTime('first day of this month'))
                    ->setParameter('end',   new \DateTime('last day of this month'))
                    ->getQuery()
                    ->getSingleScalarResult();
                break;

            default:
                return $this->json(['error' => 'Rôle non géré'], 400);
        }

        return $this->json($stats);
    }

    #[Route('/actions/assign-questions-to-quiz', name: 'app_assign_questions_to_quiz', methods: ['POST'])]
    public function assignQuestionsToQuiz(
        Request $request,
        EntityManagerInterface $em,
        QuizRepository $quizRepository,
        QuestionRepository $questionRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['quizId'], $data['questionIds']) || !is_array($data['questionIds'])) {
            return $this->json(['error' => 'quizId ou questionIds manquant(s)'], 400);
        }

        $quiz = $quizRepository->find($data['quizId']);
        if (!$quiz) {
            return $this->json(['error' => 'Quiz non trouvé'], 404);
        }

        $added     = [];
        $existing  = [];
        foreach ($data['questionIds'] as $qid) {
            $q = $questionRepository->find($qid);
            if (!$q) {
                continue;
            }
            $rel = $em->getRepository(QuizQuestion::class)
                      ->findOneBy(['quiz' => $quiz, 'question' => $q]);
            if ($rel) {
                $existing[] = $qid;
            } else {
                $qq = new QuizQuestion();
                $qq->setQuiz($quiz)->setQuestion($q);
                $em->persist($qq);
                $added[] = $qid;
            }
        }

        if (empty($added)) {
            return $this->json([
                'message'                  => 'Aucune nouvelle question ajoutée.',
                'questions_deja_affectees' => $existing,
            ]);
        }

        $em->flush();

        // recalcul points et nb question
        $rels = $em->getRepository(QuizQuestion::class)->findBy(['quiz' => $quiz]);
        $totalPts = array_reduce($rels, fn($sum, $r) => $sum + $r->getQuestion()->getPoints(), 0);
        $quiz->setPointsTotal($totalPts)->setNbQuestion(count($rels));
        $em->flush();

        return $this->json([
            'message'                  => 'Affectation terminée',
            'quiz_id'                  => $quiz->getId(),
            'questions_ajoutees'       => $added,
            'questions_deja_affectees' => $existing,
            'points_total'             => $quiz->getPointsTotal(),
            'nb_question'              => $quiz->getNbQuestion(),
        ]);
    }

    #[Route('/actions/assign-quiz', name: 'app_assign_quiz', methods: ['POST'])]
    public function assignQuiz(
        Request $request,
        EntityManagerInterface $em,
        UserRepository $userRepo,
        QuizRepository $quizRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['userId'], $data['quizId'])) {
            return $this->json(['error' => 'userId et quizId sont requis'], 400);
        }

        $user = $userRepo->find($data['userId']);
        $quiz = $quizRepo->find($data['quizId']);
        if (!$user || !$quiz) {
            return $this->json(['error' => 'Utilisateur ou Quiz non trouvé'], 404);
        }

        $exists = $em->getRepository(AffectUserQuiz::class)
                     ->findOneBy(['user' => $user, 'quiz' => $quiz]);
        if ($exists) {
            return $this->json(['error' => 'Quiz déjà affecté'], 400);
        }

        $aff = new AffectUserQuiz();
        $aff->setUser($user)->setQuiz($quiz);
        $em->persist($aff);
        $em->flush();

        return $this->json([
            'message'      => 'Quiz affecté avec succès',
            'assignmentId' => $aff->getId(),
        ], 201);
    }

    #[Route('/actions/unassign-quiz', name: 'app_unassign_quiz', methods: ['POST'])]
    public function unassignQuiz(
        Request $request,
        EntityManagerInterface $em,
        UserRepository $userRepo,
        QuizRepository $quizRepo,
        AffectUserQuizRepository $affRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['userId'], $data['quizId'])) {
            return $this->json(['error' => 'userId et quizId sont requis'], 400);
        }

        $user = $userRepo->find($data['userId']);
        $quiz = $quizRepo->find($data['quizId']);
        if (!$user || !$quiz) {
            return $this->json(['error' => 'Utilisateur ou Quiz non trouvé'], 404);
        }

        $aff = $affRepo->findOneBy(['user' => $user, 'quiz' => $quiz]);
        if (!$aff) {
            return $this->json(['error' => 'Aucune affectation trouvée'], 404);
        }

        $em->remove($aff);
        $em->flush();

        return $this->json([
            'message'             => 'Quiz désaffecté',
            'deletedAssignmentId' => $aff->getId(),
            'userId'              => $user->getId(),
            'quizId'              => $quiz->getId(),
        ]);
    }

    #[Route('/actions/quiz-questions/{quizId}', name: 'app_get_questions_by_quiz', methods: ['GET'])]
    public function getQuestionsByQuizId(
        int $quizId,
        EntityManagerInterface $em,
        QuizRepository $quizRepo
    ): JsonResponse {
        $quiz = $quizRepo->find($quizId);
        if (!$quiz) {
            return $this->json(['error' => 'Quiz non trouvé'], 404);
        }

        $rels = $em->getRepository(QuizQuestion::class)->findBy(['quiz' => $quiz]);
        $ids  = array_map(fn(QuizQuestion $qq) => $qq->getQuestion()->getId(), $rels);

        return $this->json([
            'quiz_id'      => $quizId,
            'question_ids' => $ids,
        ]);
    }

    #[Route('/actions/unissign-question-from-quiz/{idquiz}/{idquestion}', name: 'app_delete_question_from_quiz', methods: ['POST'])]
    public function deleteQuestionFromQuiz(
        int $idquiz,
        int $idquestion,
        EntityManagerInterface $em
    ): JsonResponse {
        $qq = $em->getRepository(QuizQuestion::class)
                 ->findOneBy(['quiz' => $idquiz, 'question' => $idquestion]);
        if (!$qq) {
            return $this->json(['error' => 'Relation non trouvée'], 404);
        }

        $quiz = $qq->getQuiz();
        $em->remove($qq);
        $em->flush();

        $rels = $em->getRepository(QuizQuestion::class)->findBy(['quiz' => $quiz]);
        $totalPts = array_reduce($rels, fn($sum, $r) => $sum + $r->getQuestion()->getPoints(), 0);
        $quiz->setPointsTotal($totalPts)->setNbQuestion(count($rels));
        $em->flush();

        return $this->json([
            'message'      => 'Question supprimée',
            'quiz_id'      => $quiz->getId(),
            'points_total' => $quiz->getPointsTotal(),
            'nb_question'  => $quiz->getNbQuestion(),
        ]);
    }

    #[Route('/actions/get_all_historique_user', name: 'test_get_all_user_quiz', methods: ['POST'])]
    public function getAllQuizUser(
        Request $request,
        UserQuizRepository $userQuizRepo,
        QuizQuestionRepository $quizQuestionRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['role'])) {
            return $this->json(['error' => 'Le paramètre role est requis'], 400);
        }

        $userRole = UserRole::tryFrom($data['role']);
        if (!$userRole) {
            return $this->json(['error' => 'Rôle non valide'], 400);
        }

        switch ($userRole) {
            case UserRole::ROLE_ADMIN:
                $userQuizzes = $userQuizRepo->findBy([], ['dateCreation' => 'DESC']);
                break;

            case UserRole::ROLE_USER:
            case UserRole::ROLE_RH_MANAGER:
            case UserRole::ROLE_TEAM_MANAGER:
                if (empty($data['userId'])) {
                    return $this->json(['error' => 'userId est requis pour ce rôle'], 400);
                }
                $userQuizzes = $userQuizRepo->findBy(
                    ['user' => $data['userId']],
                    ['dateCreation' => 'DESC']
                );
                break;

            default:
                return $this->json(['error' => 'Rôle non géré'], 400);
        }

        $formatted = [];
        foreach ($userQuizzes as $uq) {
            $quiz          = $uq->getQuiz();
            $quizQuestions = $quizQuestionRepo->findBy(['quiz' => $quiz]);
            $totalQuestions = count($quizQuestions);

            $questionsData = [];
            $totalTime     = 0;
            $userTotalTime = 0;
            $questionsMap  = [];

            foreach ($quizQuestions as $qq) {
                $q            = $qq->getQuestion();
                $lang         = $q->getLanguage();
                $questionTime = $q->getTime();
                $totalTime   += $questionTime ?? 0;

                $normalized = mb_strtolower(trim($q->getQuestion()));
                $questionsMap[$normalized] = [
                    'id'              => $q->getId(),
                    'correctAnswer'   => $q->getCorrectAnswer(),
                    'originalQuestion'=> $q->getQuestion(),
                    'questionTime'    => $questionTime,
                ];

                $questionsData[] = [
                    'id'            => $q->getId(),
                    'question'      => $q->getQuestion(),
                    'options'       => $q->getOptions(),
                    'correctAnswer' => $q->getCorrectAnswer(),
                    'difficulty'    => $q->getDifficulty(),
                    'points'        => $q->getPoints(),
                    'time'          => $questionTime,
                    'language'      => $lang ? [
                        'id'          => $lang->getId(),
                        'name'        => $lang->getNom(),
                        'description' => $lang->getDescription(),
                        'icon'        => $lang->getIcon(),
                        'color'       => $lang->getColor(),
                    ] : null,
                ];
            }

            $userAnswers = $uq->getUserAnswer();
            $processed   = [];
            if (is_array($userAnswers)) {
                foreach ($userAnswers as $ans) {
                    if (!isset($ans['time_user_quest'])) {
                        continue;
                    }
                    $userTotalTime += (int)$ans['time_user_quest'];
                    $key = mb_strtolower(trim($ans['question'] ?? ''));
                    $orig = $ans['question'] ?? '';
                    $correct = '';
                    $isCorrect = false;

                    if (isset($questionsMap[$key])) {
                        $correct   = $questionsMap[$key]['correctAnswer'];
                        $orig      = $questionsMap[$key]['originalQuestion'];
                        $isCorrect = (mb_strtolower(trim($ans['reponse'])) === mb_strtolower(trim($correct)));
                    }

                    $processed[] = [
                        'reponse'         => $ans['reponse'] ?? '',
                        'question'        => $orig,
                        'time_user_quest' => $ans['time_user_quest'],
                        'correct'         => $isCorrect,
                        'correctAnswer'   => $correct,
                        'questionId'      => $questionsMap[$key]['id'] ?? null,
                    ];
                }
            }

            $formatted[] = [
                'id'                         => $uq->getId(),
                'scorePoints'                => $uq->getScorePoints(),
                'correctAnswers'             => $uq->getCorrectAnswers() . '/' . $totalQuestions,
                'dateCreation'               => $uq->getDateCreation()->format('Y-m-d H:i:s'),
                'user_time_total_selon_time_total' => $userTotalTime . '/' . $totalTime,
                'userAnswer'                 => $processed,
                'user'                       => [
                    'id'       => $uq->getUser()->getId(),
                    'username' => $uq->getUser()->getUsername(),
                    'email'    => $uq->getUser()->getEmail(),
                    'roles'    => $uq->getUser()->getRoles(),
                ],
                'quiz' => [
                    'id'               => $quiz->getId(),
                    'nom'              => $quiz->getNom(),
                    'nb_question'      => $quiz->getNbQuestion(),
                    'points_total'     => $quiz->getPointsTotal(),
                    'date_debut'       => $quiz->getDateDebut()?->format('Y-m-d H:i:s'),
                    'date_fin'         => $quiz->getDateFin()?->format('Y-m-d H:i:s'),
                    'type'             => $quiz->getType(),
                    'date_creation_quiz'=> $quiz->getDateCreation()->format('Y-m-d H:i:s'),
                    'questions'        => $questionsData,
                ],
            ];
        }

        return $this->json($formatted);
    }

    #[Route('/actions/create-history', name: 'app_create_history', methods: ['POST'])]
    public function creationHistorique(
        Request $request,
        EntityManagerInterface $em,
        UserRepository $userRepo,
        QuizRepository $quizRepo,
        AffectUserQuizRepository $affRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $required = ['userId', 'quizId', 'scorePoints', 'correctAnswers', 'userAnswer'];
        foreach ($required as $f) {
            if (!isset($data[$f])) {
                return $this->json(['error' => "Le champ $f est requis"], 400);
            }
        }

        $user = $userRepo->find($data['userId']);
        $quiz = $quizRepo->find($data['quizId']);
        if (!$user || !$quiz) {
            return $this->json(['error' => 'Utilisateur ou Quiz non trouvé'], 404);
        }

        $uq = new UserQuiz();
        $uq->setUser($user)
           ->setQuiz($quiz)
           ->setScorePoints($data['scorePoints'])
           ->setCorrectAnswers($data['correctAnswers'])
           ->setUserAnswer($data['userAnswer']);
        $em->persist($uq);

        $aff = $affRepo->findOneBy(['user' => $user, 'quiz' => $quiz]);
        if ($aff) {
            $aff->setStatus('completed');
            $em->persist($aff);
        }

        $em->flush();

        return $this->json([
            'message'           => 'Historique enregistré',
            'historyId'         => $uq->getId(),
            'userId'            => $user->getId(),
            'quizId'            => $quiz->getId(),
            'score'             => $uq->getScorePoints(),
            'date'              => $uq->getDateCreation()->format('Y-m-d H:i:s'),
            'affectationUpdated'=> $aff !== null,
        ], 201);
    }

    #[Route('/actions/start-quiz', name: 'app_start_quiz', methods: ['POST'])]
    public function startQuiz(
        Request $request,
        EntityManagerInterface $em,
        UserRepository $userRepo,
        QuizRepository $quizRepo,
        AffectUserQuizRepository $affRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (!isset($data['userId'], $data['quizId'])) {
            return $this->json(['error' => 'userId et quizId sont requis'], 400);
        }

        $user = $userRepo->find($data['userId']);
        $quiz = $quizRepo->find($data['quizId']);
        if (!$user || !$quiz) {
            return $this->json(['error' => 'Utilisateur ou Quiz non trouvé'], 404);
        }

        $aff = $affRepo->findOneBy(['user' => $user, 'quiz' => $quiz]);
        if (!$aff) {
            return $this->json(['error' => 'Quiz non affecté à cet utilisateur'], 400);
        }

        $aff->setNombrePassed($aff->getNombrePassed() + 1)
            ->setStatus('in progress');
        $em->persist($aff);
        $em->flush();

        return $this->json([
            'message'      => 'Quiz démarré',
            'affectationId'=> $aff->getId(),
            'nombrePassed' => $aff->getNombrePassed(),
            'status'       => $aff->getStatus(),
        ]);
    }

    #[Route('/actions/get-affected-quiz-by-user', name: 'app_get_affected_quiz_by_user', methods: ['POST'])]
    public function getAffectedQuizByUser(
        Request $request,
        AffectUserQuizRepository $affRepo,
        QuizQuestionRepository $qqRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (empty($data['userId'])) {
            return $this->json(['error' => 'userId est requis'], 400);
        }

        $affects = $affRepo->findBy([
            'user'   => $data['userId'],
            'status' => 'pending',
        ]);

        $formatted = [];
        foreach ($affects as $aff) {
            $quiz          = $aff->getQuiz();
            $quizQuestions = $qqRepo->findBy(['quiz' => $quiz]);
            $questionsData = [];

            foreach ($quizQuestions as $qq) {
                $q    = $qq->getQuestion();
                $lang = $q->getLanguage();
                $questionsData[] = [
                    'id'            => $q->getId(),
                    'question'      => $q->getQuestion(),
                    'options'       => $q->getOptions(),
                    'correctAnswer' => $q->getCorrectAnswer(),
                    'difficulty'    => $q->getDifficulty(),
                    'points'        => $q->getPoints(),
                    'time'          => $q->getTime(),
                    'language'      => $lang ? [
                        'id'          => $lang->getId(),
                        'name'        => $lang->getNom(),
                        'description' => $lang->getDescription(),
                        'icon'        => $lang->getIcon(),
                        'color'       => $lang->getColor(),
                    ] : null,
                ];
            }

            $formatted[] = [
                'affectationId'    => $aff->getId(),
                'quiz'             => [
                    'id'             => $quiz->getId(),
                    'name'           => $quiz->getNom(),
                    'totalQuestions' => $quiz->getNbQuestion(),
                    'totalPoints'    => $quiz->getPointsTotal(),
                    'startDate'      => $quiz->getDateDebut()?->format('Y-m-d H:i:s'),
                    'endDate'        => $quiz->getDateFin()?->format('Y-m-d H:i:s'),
                    'type'           => $quiz->getType(),
                    'questions'      => $questionsData,
                ],
                'dateAffectation'  => $aff->getDateAffectation()->format('Y-m-d H:i:s'),
                'attempts'         => $aff->getNombrePassed(),
                'status'           => $aff->getStatus(),
            ];
        }

        return $this->json([
            'count'   => count($formatted),
            'quizzes' => $formatted,
        ]);
    }

    #[Route('/actions/get-all-affected-users', name: 'app_get_all_affected_users', methods: ['GET'])]
    public function getAllAffectedUsers(
        AffectUserQuizRepository $affRepo,
        QuizQuestionRepository $qqRepo
    ): JsonResponse {
        $affects = $affRepo->findBy([], ['dateAffectation' => 'DESC']);
        $formatted = [];

        foreach ($affects as $aff) {
            $user = $aff->getUser();
            $quiz = $aff->getQuiz();
            $questionsCount = count($qqRepo->findBy(['quiz' => $quiz]));

            $formatted[] = [
                'affectationId'   => $aff->getId(),
                'user'            => [
                    'id'       => $user->getId(),
                    'username' => $user->getUsername(),
                    'email'    => $user->getEmail(),
                ],
                'quiz'            => [
                    'id'             => $quiz->getId(),
                    'name'           => $quiz->getNom(),
                    'totalQuestions' => $quiz->getNbQuestion(),
                    'totalPoints'    => $quiz->getPointsTotal(),
                ],
                'dateAffectation' => $aff->getDateAffectation()->format('Y-m-d H:i:s'),
                'attempts'        => $aff->getNombrePassed(),
                'status'          => $aff->getStatus(),
                'quizDetails'     => [
                    'startDate'      => $quiz->getDateDebut()?->format('Y-m-d H:i:s'),
                    'endDate'        => $quiz->getDateFin()?->format('Y-m-d H:i:s'),
                    'questionsCount' => $questionsCount,
                ],
            ];
        }

        return $this->json([
            'count'       => count($formatted),
            'affectations'=> $formatted,
        ]);
    }
}
