<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\CaseStudy;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\UserBadge;
use App\Models\UserProgress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PercepcoesEmJogoSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        UserProgress::query()->delete();
        UserBadge::query()->delete();
        CaseStudy::query()->delete();
        QuizQuestion::query()->delete();
        Quiz::query()->delete();
        Lesson::query()->delete();
        Module::query()->delete();
        Badge::query()->delete();

        $this->seedBadges();
        $this->seedModules();
    }

    protected function seedBadges(): void
    {
        $badges = [
            [
                'name' => 'Primeiro Desafio Concluído',
                'slug' => 'primeiro-desafio-concluido',
                'icon' => 'seedling',
                'description' => 'Reconhece o primeiro passo consciente na jornada de aprendizagem.',
                'rule_type' => 'first_completion',
            ],
            [
                'name' => 'Consciência Crítica',
                'slug' => 'consciencia-critica',
                'icon' => 'sparkles',
                'description' => 'Reconhece constância de estudo e aprofundamento reflexivo.',
                'rule_type' => 'score_threshold',
                'points_threshold' => 260,
            ],
            [
                'name' => 'Escuta Ativa',
                'slug' => 'escuta-ativa',
                'icon' => 'ear',
                'description' => 'Valoriza a atenção a contextos diversos e a busca de condutas respeitosas.',
                'rule_type' => 'case_studies',
                'rule_value' => 4,
            ],
            [
                'name' => 'Agente de Equidade',
                'slug' => 'agente-de-equidade',
                'icon' => 'shield-check',
                'description' => 'Reconhece amplo engajamento com conteúdos, perguntas e estudos de caso.',
                'rule_type' => 'lessons',
                'rule_value' => 10,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::query()->create($badge);
        }
    }

    protected function seedModules(): void
    {
        foreach ($this->categories() as $index => $category) {
            $module = Module::query()->create([
                'title' => $category['module_title'],
                'slug' => Str::slug($category['module_title']),
                'bias_category' => $category['bias_category'],
                'icon' => $category['icon'],
                'summary' => $category['summary'],
                'description' => $category['description'],
                'order_index' => $index + 1,
            ]);

            Lesson::query()->create([
                'module_id' => $module->id,
                'title' => $category['lesson_title'],
                'slug' => Str::slug($category['lesson_title'] . '-' . ($index + 1)),
                'excerpt' => $category['lesson_excerpt'],
                'content' => collect($category['lesson_paragraphs'])
                    ->map(fn (string $paragraph) => "<p>{$paragraph}</p>")
                    ->implode(''),
                'estimated_minutes' => 5,
                'order_index' => 1,
            ]);

            $quiz = Quiz::query()->create([
                'module_id' => $module->id,
                'title' => 'Quiz reflexivo: ' . $category['bias_category'],
                'description' => $category['quiz_intro'],
                'points_awarded' => 10,
                'order_index' => 1,
            ]);

            foreach ($category['questions'] as $questionIndex => $question) {
                QuizQuestion::query()->create([
                    'quiz_id' => $quiz->id,
                    'prompt' => $question['prompt'],
                    'options' => $question['options'],
                    'correct_option' => $question['correct_option'],
                    'explanation' => $question['explanation'],
                    'bias_type' => $category['bias_category'],
                    'points_awarded' => 10,
                    'order_index' => $questionIndex + 1,
                ]);
            }

            foreach ($category['case_studies'] as $caseIndex => $caseStudy) {
                CaseStudy::query()->create([
                    'module_id' => $module->id,
                    'title' => $caseStudy['title'],
                    'scenario' => $caseStudy['scenario'],
                    'options' => $caseStudy['options'],
                    'correct_option' => $caseStudy['correct_option'],
                    'feedback_correct' => $caseStudy['feedback_correct'],
                    'feedback_incorrect' => $caseStudy['feedback_incorrect'],
                    'reflection' => $caseStudy['reflection'],
                    'recommended_conduct' => $caseStudy['recommended_conduct'],
                    'points_awarded' => 25,
                    'order_index' => $caseIndex + 1,
                ]);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function categories(): array
    {
        return [
            [
                'module_title' => 'Reconhecendo o viés racial nas decisões cotidianas',
                'bias_category' => 'Viés racial',
                'icon' => 'balance',
                'summary' => 'Reflete sobre como associações automáticas ligadas à raça podem afetar linguagem, acolhimento, triagem e julgamento profissional.',
                'description' => 'O módulo convida à observação cuidadosa de práticas de trabalho e atendimento ao público para fortalecer equidade racial e respeito institucional.',
                'lesson_title' => 'Aprenda: viés racial e equidade institucional',
                'lesson_excerpt' => 'Associações automáticas podem influenciar percepções de competência, risco, credibilidade e pertencimento sem intenção consciente.',
                'lesson_paragraphs' => [
                    'Vieses inconscientes são associações aprendidas ao longo da vida social. Mesmo quando uma pessoa valoriza igualdade, essas associações podem interferir em interpretações rápidas, especialmente em contextos de pressão, rotina intensa e pouca revisão de critérios.',
                    'No ambiente de trabalho, o viés racial pode aparecer quando se presume menor preparo, maior agressividade ou menor legitimidade da fala de pessoas negras. Em instituições, isso pode impactar acolhimento, distribuição de oportunidades, tempo de escuta e confiança atribuída a relatos.',
                    'Racismo estrutural diz respeito a padrões históricos e sociais que distribuem vantagens e desvantagens de forma desigual. Reconhecer isso não serve para culpabilizar indivíduos, mas para revisar processos, linguagem, critérios e condutas.',
                    'Interromper vieses exige pausas deliberadas: usar critérios objetivos, checar se o mesmo comportamento seria interpretado da mesma forma em outra pessoa, ampliar escuta e registrar decisões com fundamento claro.',
                    'Boas práticas incluem acolhimento respeitoso, observação de barreiras institucionais, revisão periódica de processos e compromisso com escuta ativa e equidade no atendimento ao público.',
                ],
                'quiz_intro' => 'Situações abaixo convidam à identificação de respostas institucionais mais justas e cuidadosas.',
                'questions' => [
                    [
                        'prompt' => 'Durante uma reunião, uma servidora negra apresenta uma proposta e recebe menos perguntas técnicas do que colegas, sendo tratada apenas como apoio operacional. Qual leitura é mais adequada?',
                        'options' => [
                            'A dinâmica pode refletir um viés racial sobre quem é visto como referência técnica.',
                            'Isso sempre mostra falta de experiência da servidora.',
                            'É melhor não comentar para evitar desconforto.',
                            'A situação não tem relação com ambiente institucional.',
                        ],
                        'correct_option' => 'A dinâmica pode refletir um viés racial sobre quem é visto como referência técnica.',
                        'explanation' => 'O viés racial pode influenciar quem é percebido como autoridade ou competência técnica. Nomear a possibilidade ajuda a revisar práticas sem acusação pessoal.',
                    ],
                    [
                        'prompt' => 'No atendimento ao público, uma pessoa negra relata ter sido tratada de modo desigual e o profissional responde imediatamente que deve ter sido mal-entendido. Qual é a melhor conduta inicial?',
                        'options' => [
                            'Escutar o relato com atenção, registrar a demanda e apurar com seriedade.',
                            'Explicar que a instituição não pratica discriminação e encerrar o tema.',
                            'Pedir que a pessoa volte outro dia, quando estiver mais calma.',
                            'Comparar com experiências pessoais para relativizar o relato.',
                        ],
                        'correct_option' => 'Escutar o relato com atenção, registrar a demanda e apurar com seriedade.',
                        'explanation' => 'Acolhimento institucional começa com escuta qualificada, registro e apuração. Negar de saída pode reproduzir invisibilização do problema.',
                    ],
                    [
                        'prompt' => 'Dois candidatos têm experiências equivalentes, mas um deles é descrito como "mais alinhado ao perfil" sem critérios claros. O que ajuda a reduzir viés racial nesse processo?',
                        'options' => [
                            'Definir critérios objetivos antes da avaliação e revisar justificativas.',
                            'Confiar apenas na primeira impressão dos avaliadores.',
                            'Escolher quem tem estilo mais parecido com a equipe atual.',
                            'Evitar documentar as razões da decisão.',
                        ],
                        'correct_option' => 'Definir critérios objetivos antes da avaliação e revisar justificativas.',
                        'explanation' => 'Critérios prévios e documentação reduzem espaço para associações subjetivas que podem reproduzir desigualdades raciais.',
                    ],
                    [
                        'prompt' => 'Uma pessoa usuária é seguida com maior rigor por segurança interna sem comportamento que justifique a abordagem. Que tipo de alerta institucional isso acende?',
                        'options' => [
                            'Possível associação automática entre raça e suspeição.',
                            'Aplicação neutra do protocolo em qualquer circunstância.',
                            'Prova de que a pessoa realmente oferece risco.',
                            'Tema que deve ser tratado apenas fora da instituição.',
                        ],
                        'correct_option' => 'Possível associação automática entre raça e suspeição.',
                        'explanation' => 'Associar determinados grupos a risco sem base concreta é um exemplo clássico de viés. Protocolos precisam ser aplicados com proporcionalidade e fundamento.',
                    ],
                    [
                        'prompt' => 'Ao revisar materiais internos, percebe-se que pessoas negras raramente aparecem em posições de liderança nas imagens. Qual resposta é mais alinhada à inclusão?',
                        'options' => [
                            'Revisar a comunicação para ampliar representação e coerência institucional.',
                            'Manter como está, pois imagens não influenciam percepção.',
                            'Trocar somente quando houver reclamação formal.',
                            'Entender que esse cuidado é assunto apenas de publicidade.',
                        ],
                        'correct_option' => 'Revisar a comunicação para ampliar representação e coerência institucional.',
                        'explanation' => 'Representação comunica pertencimento e expectativas. Revisar materiais é uma ação concreta de inclusão e sensibilização institucional.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Atendimento interrompido',
                        'scenario' => 'Uma usuária negra tenta explicar sua demanda no balcão, mas é interrompida repetidamente e ouve que "alguém mais calmo" poderá ajudar melhor. Você acompanha a situação.',
                        'options' => [
                            'Intervir com respeito, garantir que a usuária conclua o relato e oferecer atendimento qualificado.',
                            'Pedir que a usuária reduza a fala e retorne depois.',
                            'Manter distância para não gerar constrangimento à equipe.',
                            'Tratar o episódio como conflito comum sem necessidade de ajuste.',
                        ],
                        'correct_option' => 'Intervir com respeito, garantir que a usuária conclua o relato e oferecer atendimento qualificado.',
                        'feedback_correct' => 'A conduta protege a dignidade da usuária, reduz interrupções indevidas e reforça responsabilidade institucional no acolhimento.',
                        'feedback_incorrect' => 'A omissão ou a minimização pode reforçar desigualdade no atendimento e transmitir mensagem de deslegitimação do relato.',
                        'reflection' => 'Quem é escutado com atenção e quem precisa provar mais para ser levado a sério?',
                        'recommended_conduct' => 'Assegurar escuta integral, linguagem respeitosa, registro adequado e revisão do procedimento com a equipe.',
                    ],
                    [
                        'title' => 'Distribuição de tarefas visíveis',
                        'scenario' => 'Em um setor, colegas negros são chamados com frequência para tarefas de apoio e raramente para representar a equipe em reuniões estratégicas. A chefia afirma que é apenas conveniência.',
                        'options' => [
                            'Levar a observação à chefia com dados e sugerir critérios transparentes de distribuição de oportunidades.',
                            'Aceitar a justificativa porque não houve intenção declarada.',
                            'Falar apenas com colegas fora do ambiente de trabalho.',
                            'Esperar que a situação se resolva sozinha ao longo do tempo.',
                        ],
                        'correct_option' => 'Levar a observação à chefia com dados e sugerir critérios transparentes de distribuição de oportunidades.',
                        'feedback_correct' => 'Usar dados e critérios objetivos ajuda a transformar percepção em ação institucional responsável.',
                        'feedback_incorrect' => 'Sem revisão de critérios, padrões desiguais podem se repetir e limitar reconhecimento profissional.',
                        'reflection' => 'Quais oportunidades de visibilidade e desenvolvimento estão sendo distribuídas de forma desigual?',
                        'recommended_conduct' => 'Monitorar distribuição de tarefas, revisar critérios e garantir acesso equitativo a espaços de visibilidade e decisão.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés de gênero e reconhecimento profissional',
                'bias_category' => 'Viés de gênero',
                'icon' => 'compass',
                'summary' => 'Examina como expectativas sobre gênero influenciam liderança, escuta, divisão de tarefas e avaliação de desempenho.',
                'description' => 'A proposta ajuda a perceber como estereótipos de gênero podem afetar a experiência de trabalho e o atendimento institucional.',
                'lesson_title' => 'Aprenda: gênero, estereótipos e decisões no trabalho',
                'lesson_excerpt' => 'Papéis socialmente atribuídos a mulheres e homens podem influenciar avaliações de autoridade, firmeza, cuidado e disponibilidade.',
                'lesson_paragraphs' => [
                    'Vieses de gênero podem levar pessoas a interpretar a mesma conduta de maneiras diferentes conforme quem a realiza. Uma fala objetiva pode ser vista como liderança em um caso e como excessiva rigidez em outro.',
                    'No trabalho, esses vieses afetam distribuição de tarefas, reconhecimento técnico, convites para fala pública e expectativa de disponibilidade para atividades de cuidado ou apoio.',
                    'Em ambientes institucionais, a revisão de critérios ajuda a impedir que estereótipos substituam análise profissional. O objetivo não é apontar culpa individual, mas fortalecer decisões consistentes e equitativas.',
                    'Interromper o viés passa por perguntar se a avaliação mudaria caso o gênero da pessoa fosse outro e se a tarefa está sendo designada por competência ou por expectativa social.',
                    'Boas práticas incluem critérios explícitos, repartição justa de tarefas invisíveis, atenção à linguagem e abertura para revisão de decisões com impacto sobre carreira e atendimento.',
                ],
                'quiz_intro' => 'As perguntas exploram situações frequentes em que estereótipos de gênero podem se infiltrar em decisões aparentemente neutras.',
                'questions' => [
                    [
                        'prompt' => 'Uma gestora é descrita como "dura demais" por adotar o mesmo nível de objetividade que costuma ser elogiado em gestores homens. O que essa diferença sugere?',
                        'options' => [
                            'Possível viés de gênero na interpretação de comportamentos de liderança.',
                            'Prova de que a gestora precisa evitar decisões firmes.',
                            'Questão exclusivamente de personalidade, sem impacto institucional.',
                            'Situação sem relevância para a cultura organizacional.',
                        ],
                        'correct_option' => 'Possível viés de gênero na interpretação de comportamentos de liderança.',
                        'explanation' => 'O mesmo comportamento pode receber leituras distintas segundo expectativas de gênero. Perceber esse padrão ajuda a revisar critérios de avaliação.',
                    ],
                    [
                        'prompt' => 'Em reuniões, tarefas de organização e registro são sempre direcionadas às mulheres da equipe. Qual resposta é mais adequada?',
                        'options' => [
                            'Revisar a divisão de tarefas para que apoio e visibilidade sejam distribuídos com equilíbrio.',
                            'Manter a prática porque essas tarefas combinam melhor com perfis cuidadosos.',
                            'Considerar normal, já que ninguém reclamou formalmente.',
                            'Definir que cada mulher escolha se quer continuar com essas atividades.',
                        ],
                        'correct_option' => 'Revisar a divisão de tarefas para que apoio e visibilidade sejam distribuídos com equilíbrio.',
                        'explanation' => 'Quando tarefas invisíveis recaem sempre sobre o mesmo grupo, há impacto sobre tempo, reconhecimento e oportunidades de desenvolvimento.',
                    ],
                    [
                        'prompt' => 'No atendimento ao público, uma usuária pede orientação técnica e o servidor responde olhando para o colega homem, apesar de a especialista presente ser uma mulher. Qual cuidado caberia?',
                        'options' => [
                            'Reconhecer a especialidade da profissional e direcionar a fala a quem tem a atribuição técnica.',
                            'Aceitar o fluxo da conversa para não constranger ninguém.',
                            'Responder em nome da colega para ganhar tempo.',
                            'Encerrar o atendimento e remarcar para outro dia.',
                        ],
                        'correct_option' => 'Reconhecer a especialidade da profissional e direcionar a fala a quem tem a atribuição técnica.',
                        'explanation' => 'Dar visibilidade à autoridade técnica correta reduz vieses e fortalece respeito profissional.',
                    ],
                    [
                        'prompt' => 'Uma candidata grávida é avaliada como "menos disponível" sem que a entrevista tenha levantado essa informação. Qual princípio ajuda a corrigir a análise?',
                        'options' => [
                            'Avaliar com base em critérios objetivos e evidências, não em suposições sobre gênero e maternidade.',
                            'Presumir menor disponibilidade para evitar futuros problemas de agenda.',
                            'Escolher outro perfil para simplificar a gestão da equipe.',
                            'Perguntar detalhes pessoais para confirmar a hipótese.',
                        ],
                        'correct_option' => 'Avaliar com base em critérios objetivos e evidências, não em suposições sobre gênero e maternidade.',
                        'explanation' => 'Suposições sobre maternidade e disponibilidade podem gerar discriminação. Critérios objetivos são essenciais.',
                    ],
                    [
                        'prompt' => 'Ao elogiar um servidor homem por "ajudar muito no cuidado da equipe", a instituição reforça que o cuidado é algo excepcional para homens. O que isso demonstra?',
                        'options' => [
                            'Estereótipos de gênero também podem limitar expectativas sobre homens.',
                            'Um elogio neutro sem qualquer mensagem implícita.',
                            'Uma estratégia obrigatória de incentivo.',
                            'Tema irrelevante para práticas de inclusão.',
                        ],
                        'correct_option' => 'Estereótipos de gênero também podem limitar expectativas sobre homens.',
                        'explanation' => 'Vieses de gênero afetam diferentes grupos ao associar certas competências ou responsabilidades a um único perfil esperado.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Apresentação ignorada',
                        'scenario' => 'Uma analista apresenta dados em uma reunião e a fala só é acolhida quando um colega homem repete a mesma ideia minutos depois.',
                        'options' => [
                            'Registrar a autoria da contribuição, retomar o mérito da fala original e ajustar a dinâmica da reunião.',
                            'Deixar seguir para evitar prolongar a discussão.',
                            'Parabenizar os dois da mesma forma e encerrar o tema.',
                            'Orientar a analista a ser mais incisiva da próxima vez.',
                        ],
                        'correct_option' => 'Registrar a autoria da contribuição, retomar o mérito da fala original e ajustar a dinâmica da reunião.',
                        'feedback_correct' => 'A ação corrige invisibilização, reconhece autoria e sinaliza cuidado institucional com participação equitativa.',
                        'feedback_incorrect' => 'Quando a autoria não é reconhecida, a prática tende a se repetir e pode comprometer confiança e pertencimento.',
                        'reflection' => 'Quem tem suas ideias reconhecidas com facilidade e quem precisa repeti-las ou validá-las mais vezes?',
                        'recommended_conduct' => 'Nomear a contribuição original, redistribuir turnos de fala e reforçar reconhecimento técnico com clareza.',
                    ],
                    [
                        'title' => 'Distribuição automática de cuidado',
                        'scenario' => 'Em um evento interno, a coordenação pede que apenas mulheres cuidem do acolhimento e do suporte aos participantes, enquanto homens ficam com falas técnicas.',
                        'options' => [
                            'Propor redistribuição de tarefas, considerando competências e oportunidades de visibilidade para toda a equipe.',
                            'Aceitar o arranjo por ser uma solução prática.',
                            'Compensar depois com um agradecimento coletivo.',
                            'Evitar mexer porque o evento já está organizado.',
                        ],
                        'correct_option' => 'Propor redistribuição de tarefas, considerando competências e oportunidades de visibilidade para toda a equipe.',
                        'feedback_correct' => 'A proposta enfrenta um padrão desigual sem personalizar o problema e melhora a experiência institucional.',
                        'feedback_incorrect' => 'Manter a prática reforça papéis estereotipados e concentra visibilidade técnica em um único grupo.',
                        'reflection' => 'Quais tarefas dão reconhecimento e quais permanecem invisíveis?',
                        'recommended_conduct' => 'Planejar eventos com repartição equilibrada entre acolhimento, mediação, decisão e exposição técnica.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés etário e valorização intergeracional',
                'bias_category' => 'Viés etário',
                'icon' => 'clock',
                'summary' => 'Aborda suposições sobre idade ligadas a inovação, produtividade, adaptação tecnológica e escuta.',
                'description' => 'O módulo reforça que competência e capacidade de aprendizagem não devem ser reduzidas a faixas etárias.',
                'lesson_title' => 'Aprenda: idade, experiência e atualização contínua',
                'lesson_excerpt' => 'Supor que pessoas mais jovens sabem menos ou que pessoas mais velhas resistem a mudanças pode empobrecer decisões e relações de trabalho.',
                'lesson_paragraphs' => [
                    'O viés etário aparece quando idade é usada como atalho para presumir capacidade, abertura ao novo, maturidade ou habilidade técnica. Essas conclusões apressadas podem afetar oportunidades e qualidade do diálogo.',
                    'No ambiente profissional, o problema surge tanto contra pessoas mais velhas quanto contra pessoas mais jovens. Um grupo pode ser tratado como menos inovador, enquanto outro é visto como imaturo sem base suficiente.',
                    'Interromper esse viés requer separar experiência real, desempenho observado e necessidade de desenvolvimento de suposições ligadas à faixa etária.',
                    'Quando a instituição valoriza trocas intergeracionais, amplia repertório, reduz estereótipos e fortalece aprendizagem coletiva.',
                    'Boas práticas incluem critérios claros de avaliação, capacitação acessível a todas as idades e oportunidades de fala e liderança distribuídas com equilíbrio.',
                ],
                'quiz_intro' => 'As perguntas a seguir tratam de decisões que podem ser influenciadas por percepções automáticas sobre idade.',
                'questions' => [
                    [
                        'prompt' => 'Uma servidora mais velha não é convidada para um curso de tecnologia porque a chefia presume que ela não terá interesse. Qual é o problema dessa decisão?',
                        'options' => [
                            'Ela foi baseada em suposição etária, e não em diálogo ou critério objetivo.',
                            'É uma escolha normal para poupar a servidora.',
                            'Treinamentos de tecnologia devem priorizar apenas profissionais jovens.',
                            'Não há impacto institucional quando a intenção é positiva.',
                        ],
                        'correct_option' => 'Ela foi baseada em suposição etária, e não em diálogo ou critério objetivo.',
                        'explanation' => 'Boa intenção não substitui critérios justos. Pressupor desinteresse ou incapacidade pela idade pode excluir oportunidades.',
                    ],
                    [
                        'prompt' => 'Um servidor recém-ingresso sugere melhoria de fluxo e ouve que "ainda não tem idade para entender a complexidade". O que seria mais adequado?',
                        'options' => [
                            'Avaliar a proposta pelo mérito e oferecer contexto adicional, sem desqualificar pela idade.',
                            'Ignorar a proposta até que ele tenha mais tempo de casa.',
                            'Pedir que alguém mais velho apresente a mesma ideia.',
                            'Explicar que juventude e prudência são incompatíveis.',
                        ],
                        'correct_option' => 'Avaliar a proposta pelo mérito e oferecer contexto adicional, sem desqualificar pela idade.',
                        'explanation' => 'Desqualificar pela idade reduz inovação e participação. A análise deve se concentrar no conteúdo e nos critérios aplicáveis.',
                    ],
                    [
                        'prompt' => 'Em uma seleção, a comissão comenta que uma candidata jovem "talvez não transmita autoridade" ao público. Qual cuidado é necessário?',
                        'options' => [
                            'Revisar se a impressão está sustentada por evidências ou por estereótipos ligados à idade.',
                            'Retirar a candidata do processo para evitar riscos de imagem.',
                            'Usar idade como critério secundário de desempate.',
                            'Presumir que usuários preferem sempre pessoas mais velhas.',
                        ],
                        'correct_option' => 'Revisar se a impressão está sustentada por evidências ou por estereótipos ligados à idade.',
                        'explanation' => 'Autoridade profissional deve ser analisada com base em competências, preparo e conduta, não em aparência etária.',
                    ],
                    [
                        'prompt' => 'A equipe decide que pessoas mais velhas não participarão de um projeto novo para não "se desgastarem". O que essa fala pode ocultar?',
                        'options' => [
                            'Um paternalismo que reduz autonomia e acesso a oportunidades.',
                            'Uma prática neutra sem qualquer consequência.',
                            'Uma medida obrigatória de proteção institucional.',
                            'Uma evidência de que o projeto exige apenas juventude.',
                        ],
                        'correct_option' => 'Um paternalismo que reduz autonomia e acesso a oportunidades.',
                        'explanation' => 'Decisões protetivas sem escuta da pessoa podem reproduzir exclusão. Autonomia e critérios transparentes são essenciais.',
                    ],
                    [
                        'prompt' => 'Ao montar um grupo de trabalho, a chefia busca diversidade geracional. Qual benefício essa escolha pode trazer?',
                        'options' => [
                            'Combinar experiências, perspectivas e repertórios distintos na solução de problemas.',
                            'Apenas melhorar a imagem externa da unidade.',
                            'Substituir critérios técnicos por equilíbrio etário.',
                            'Eliminar qualquer necessidade de capacitação.',
                        ],
                        'correct_option' => 'Combinar experiências, perspectivas e repertórios distintos na solução de problemas.',
                        'explanation' => 'Diversidade geracional bem gerida amplia qualidade da análise e favorece aprendizagem mútua.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Capacitação seletiva',
                        'scenario' => 'A coordenação pretende inscrever apenas os profissionais mais jovens em uma formação sobre sistemas digitais, argumentando que os mais experientes já estão próximos de se aposentar.',
                        'options' => [
                            'Sugerir inscrição baseada em necessidade e interesse, oferecendo acesso equitativo a toda a equipe.',
                            'Apoiar a decisão para concentrar recursos em quem ficará mais tempo na unidade.',
                            'Esperar manifestação espontânea dos mais velhos antes de tratar do tema.',
                            'Excluir o grupo mais experiente para ganhar agilidade.',
                        ],
                        'correct_option' => 'Sugerir inscrição baseada em necessidade e interesse, oferecendo acesso equitativo a toda a equipe.',
                        'feedback_correct' => 'A conduta preserva autonomia e evita que idade seja usada como filtro automático de aprendizagem.',
                        'feedback_incorrect' => 'Associar tempo de carreira a menor necessidade de atualização pode limitar participação e reforçar estereótipos.',
                        'reflection' => 'Quem está recebendo oportunidades de atualização e com base em quais critérios?',
                        'recommended_conduct' => 'Abrir formação para todos os perfis, mapear necessidades reais e incentivar trocas intergeracionais.',
                    ],
                    [
                        'title' => 'Escuta desqualificada',
                        'scenario' => 'Em uma conversa de atendimento, uma estagiária oferece uma boa solução, mas a sugestão é desconsiderada com a frase: "você ainda é muito nova para entender essas situações".',
                        'options' => [
                            'Recentrar a discussão no mérito da proposta e usar a situação para orientar uma escuta mais respeitosa.',
                            'Concordar com a frase para preservar a hierarquia.',
                            'Pedir que a estagiária fale menos em próximas reuniões.',
                            'Transformar o comentário em brincadeira para aliviar o clima.',
                        ],
                        'correct_option' => 'Recentrar a discussão no mérito da proposta e usar a situação para orientar uma escuta mais respeitosa.',
                        'feedback_correct' => 'A ação reforça ambiente de aprendizado e evita que idade substitua análise técnica.',
                        'feedback_incorrect' => 'Normalizar a desqualificação pode inibir participação e reduzir contribuição de pessoas em início de carreira.',
                        'reflection' => 'Como garantir que escuta e desenvolvimento coexistam sem hierarquias desnecessárias?',
                        'recommended_conduct' => 'Avaliar ideias pelo conteúdo, oferecer orientação contextual e promover respeito entre diferentes gerações.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés de afinidade e relações de proximidade',
                'bias_category' => 'Viés de afinidade',
                'icon' => 'users',
                'summary' => 'Ajuda a perceber como semelhanças pessoais podem influenciar confiança, oportunidades e leitura de desempenho.',
                'description' => 'Afinidade pode ser positiva para convivência, mas precisa ser observada para não concentrar oportunidades e validação em grupos semelhantes.',
                'lesson_title' => 'Aprenda: afinidade, pertencimento e imparcialidade',
                'lesson_excerpt' => 'Tendemos a nos aproximar de quem parece compartilhar trajetória, estilo, rede social ou referências semelhantes às nossas.',
                'lesson_paragraphs' => [
                    'O viés de afinidade ocorre quando confiança, acolhimento ou avaliação positiva se concentram em pessoas percebidas como mais parecidas conosco. Isso pode acontecer sem intenção explícita.',
                    'No trabalho, a afinidade pode influenciar convites para projetos, circulação de informações, mentoria e interpretação de erros e acertos.',
                    'Em instituições, o desafio é garantir que simpatia pessoal não substitua critérios justos. Processos transparentes ajudam a distribuir oportunidades com maior equidade.',
                    'Uma pergunta útil é: eu avaliaria essa pessoa da mesma forma se não compartilhasse com ela referências, aparência, origem ou trajetória parecidas com as minhas?',
                    'Boas práticas incluem ampliar redes, criar critérios objetivos e monitorar quem está sendo mais ouvido, indicado ou desenvolvido.',
                ],
                'quiz_intro' => 'As perguntas abaixo exploram como a proximidade pode influenciar decisões cotidianas.',
                'questions' => [
                    [
                        'prompt' => 'Em um processo de escolha para representar a equipe, a chefia tende a convidar sempre quem tem estilo de comunicação parecido com o dela. Qual risco existe?',
                        'options' => [
                            'O viés de afinidade pode limitar diversidade de vozes e oportunidades.',
                            'Não há risco, pois semelhança garante melhor resultado.',
                            'É obrigatório escolher pessoas com maior identificação pessoal.',
                            'Afinidade não interfere em decisões profissionais.',
                        ],
                        'correct_option' => 'O viés de afinidade pode limitar diversidade de vozes e oportunidades.',
                        'explanation' => 'Quando afinidade substitui critérios amplos, oportunidades podem se concentrar em perfis semelhantes ao de quem decide.',
                    ],
                    [
                        'prompt' => 'Durante entrevistas, um avaliador se sente mais confortável com candidatos da mesma universidade. O que ajuda a reduzir esse viés?',
                        'options' => [
                            'Usar roteiro padronizado e comparar respostas com critérios previamente definidos.',
                            'Confiar na sensação de conexão para escolher melhor.',
                            'Valorizar espontaneamente trajetórias parecidas com a própria.',
                            'Evitar registrar notas detalhadas.',
                        ],
                        'correct_option' => 'Usar roteiro padronizado e comparar respostas com critérios previamente definidos.',
                        'explanation' => 'Padronização e critérios prévios reduzem o peso da identificação pessoal na avaliação.',
                    ],
                    [
                        'prompt' => 'Uma colega recebe feedback sempre mais brando por ser próxima da coordenação. Que alerta institucional isso merece?',
                        'options' => [
                            'Afinidade pode estar afetando a consistência na gestão de desempenho.',
                            'Proximidade pessoal melhora naturalmente qualquer avaliação.',
                            'Feedback não precisa ser coerente entre pessoas.',
                            'Situação irrelevante enquanto não houver conflito formal.',
                        ],
                        'correct_option' => 'Afinidade pode estar afetando a consistência na gestão de desempenho.',
                        'explanation' => 'Quando regras e feedback variam por proximidade, a confiança na imparcialidade institucional diminui.',
                    ],
                    [
                        'prompt' => 'No atendimento ao público, um usuário é tratado com mais informalidade positiva porque partilha da mesma região e sotaque do atendente. Qual cuidado é necessário?',
                        'options' => [
                            'Garantir acolhimento respeitoso e equivalente a todas as pessoas usuárias.',
                            'Manter preferência por quem parece mais próximo culturalmente.',
                            'Atender com prioridade apenas quem gera maior identificação.',
                            'Transferir automaticamente os demais atendimentos.',
                        ],
                        'correct_option' => 'Garantir acolhimento respeitoso e equivalente a todas as pessoas usuárias.',
                        'explanation' => 'Afinidade cultural pode gerar aproximação espontânea, mas o atendimento institucional precisa preservar isonomia e respeito.',
                    ],
                    [
                        'prompt' => 'Ao montar um grupo de trabalho, qual pergunta ajuda a revisar possível viés de afinidade?',
                        'options' => [
                            'Estou escolhendo com base em competência e complementaridade ou em quem me é mais familiar?',
                            'Quem concorda comigo mais rápido deve entrar primeiro?',
                            'Semelhança pessoal sempre melhora a equipe?',
                            'É melhor evitar qualquer pessoa com trajetória diferente?',
                        ],
                        'correct_option' => 'Estou escolhendo com base em competência e complementaridade ou em quem me é mais familiar?',
                        'explanation' => 'A pergunta desloca o foco da familiaridade para critérios profissionais e diversidade útil à tarefa.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Grupo sempre igual',
                        'scenario' => 'Os projetos estratégicos da unidade são sempre distribuídos ao mesmo círculo de pessoas próximas da coordenação, embora outros perfis também tenham preparo para contribuir.',
                        'options' => [
                            'Sugerir critérios transparentes para participação e rodízio de oportunidades.',
                            'Aceitar porque confiança pessoal agiliza a execução.',
                            'Aguardar a próxima troca de chefia para discutir o tema.',
                            'Indicar apenas pessoas que já convivem bem com a coordenação.',
                        ],
                        'correct_option' => 'Sugerir critérios transparentes para participação e rodízio de oportunidades.',
                        'feedback_correct' => 'A proposta amplia justiça procedimental e reduz dependência de redes informais para acesso a projetos relevantes.',
                        'feedback_incorrect' => 'Sem critérios claros, a equipe pode perceber favorecimento e pouca abertura a perfis diversos.',
                        'reflection' => 'Quem tem acesso recorrente a oportunidades valiosas e por quê?',
                        'recommended_conduct' => 'Definir critérios objetivos, publicizar oportunidades e monitorar participação de diferentes perfis.',
                    ],
                    [
                        'title' => 'Atendimento preferencial informal',
                        'scenario' => 'Você percebe que um servidor dedica mais tempo e cordialidade a usuários com quem compartilha origem regional, enquanto outros recebem atendimento mais apressado.',
                        'options' => [
                            'Orientar a padronização do acolhimento e revisar o fluxo para garantir isonomia.',
                            'Manter a prática porque a simpatia ajuda o trabalho.',
                            'Deixar a situação sem comentário para não parecer crítica pessoal.',
                            'Reduzir o tempo de todos os atendimentos indiscriminadamente.',
                        ],
                        'correct_option' => 'Orientar a padronização do acolhimento e revisar o fluxo para garantir isonomia.',
                        'feedback_correct' => 'A medida fortalece qualidade do atendimento e evita vantagens informais baseadas em identificação pessoal.',
                        'feedback_incorrect' => 'Ignorar a diferença pode naturalizar tratamento desigual entre usuários.',
                        'reflection' => 'A proximidade espontânea está alterando a qualidade institucional do serviço?',
                        'recommended_conduct' => 'Estabelecer parâmetros claros de atendimento e reforçar que cordialidade e atenção devem alcançar todas as pessoas.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés de confirmação e leitura seletiva de evidências',
                'bias_category' => 'Viés de confirmação',
                'icon' => 'search',
                'summary' => 'Explora a tendência de buscar ou valorizar mais informações que confirmem impressões iniciais.',
                'description' => 'O módulo ajuda a revisar decisões quando hipóteses prévias passam a orientar excessivamente a leitura dos fatos.',
                'lesson_title' => 'Aprenda: confirmação, hipóteses e cautela analítica',
                'lesson_excerpt' => 'Quando formamos uma impressão inicial, podemos procurar sinais que a confirmem e ignorar elementos que a desafiam.',
                'lesson_paragraphs' => [
                    'O viés de confirmação é a tendência de prestar mais atenção às informações que reforçam o que já pensamos, reduzindo abertura para dados dissonantes.',
                    'No ambiente de trabalho, ele pode influenciar avaliações de desempenho, análise de relatos, investigação de problemas e condução de reuniões.',
                    'Em atendimento ao público, esse viés pode levar profissionais a interpretar falas e documentos de forma parcial, reforçando uma conclusão antecipada.',
                    'Interromper o viés exige formular hipóteses alternativas, verificar evidências contrárias e registrar fundamentos de maneira equilibrada.',
                    'Boas práticas incluem dupla checagem, revisão por pares, critérios transparentes e perguntas que ampliem a análise antes da decisão final.',
                ],
                'quiz_intro' => 'As perguntas a seguir mostram como impressões iniciais podem ganhar peso excessivo nas decisões.',
                'questions' => [
                    [
                        'prompt' => 'Após ouvir que um servidor costuma atrasar entregas, a chefia passa a notar apenas seus erros e ignora semanas de bom desempenho. Que viés pode estar presente?',
                        'options' => [
                            'Viés de confirmação, ao privilegiar evidências que reforçam a impressão inicial.',
                            'Viés de afinidade, por excesso de proximidade.',
                            'Ausência completa de viés, pois a chefia está observando fatos.',
                            'Somente um problema de memória sem efeito prático.',
                        ],
                        'correct_option' => 'Viés de confirmação, ao privilegiar evidências que reforçam a impressão inicial.',
                        'explanation' => 'Quando a atenção se fixa em sinais que confirmam uma crença e desconsidera evidências contrárias, o julgamento tende a ficar desequilibrado.',
                    ],
                    [
                        'prompt' => 'No atendimento, um profissional supõe que a usuária não compreendeu o procedimento e passa a interpretar todas as perguntas como prova disso. O que seria mais adequado?',
                        'options' => [
                            'Checar a hipótese com perguntas abertas e considerar outras explicações para as dúvidas apresentadas.',
                            'Repetir a mesma explicação até que a usuária concorde.',
                            'Encerrar rapidamente o atendimento por falta de compreensão.',
                            'Presumir que questionamentos indicam sempre desinformação.',
                        ],
                        'correct_option' => 'Checar a hipótese com perguntas abertas e considerar outras explicações para as dúvidas apresentadas.',
                        'explanation' => 'Perguntas abertas e análise mais ampla evitam que uma hipótese inicial distorça toda a leitura da situação.',
                    ],
                    [
                        'prompt' => 'Em uma apuração interna, por que é importante buscar também evidências que contrariem a primeira versão dos fatos?',
                        'options' => [
                            'Porque isso reduz o risco de decisão parcial e fortalece a justiça procedimental.',
                            'Porque versões contraditórias sempre anulam a investigação.',
                            'Porque evidências contrárias servem apenas para arquivamento.',
                            'Porque a hipótese inicial nunca deve ser utilizada.',
                        ],
                        'correct_option' => 'Porque isso reduz o risco de decisão parcial e fortalece a justiça procedimental.',
                        'explanation' => 'Considerar informações contrárias melhora a qualidade analítica e reduz decisões baseadas em leitura seletiva.',
                    ],
                    [
                        'prompt' => 'Uma reunião começa com a frase "já sabemos quem costuma criar problemas". Qual risco essa abordagem cria?',
                        'options' => [
                            'A discussão pode ser conduzida para confirmar um rótulo, e não para entender o problema com equilíbrio.',
                            'Ela acelera a solução sem qualquer efeito colateral.',
                            'Ajuda a equipe a manter total neutralidade.',
                            'É necessária sempre que há histórico de conflitos.',
                        ],
                        'correct_option' => 'A discussão pode ser conduzida para confirmar um rótulo, e não para entender o problema com equilíbrio.',
                        'explanation' => 'Rótulos prévios estreitam a investigação e podem contaminar a interpretação de novos fatos.',
                    ],
                    [
                        'prompt' => 'Qual prática ajuda mais a conter o viés de confirmação em avaliações de desempenho?',
                        'options' => [
                            'Usar registros periódicos, critérios definidos e revisão com base em evidências variadas.',
                            'Confiar na lembrança mais recente do avaliador.',
                            'Considerar apenas relatos informais da equipe.',
                            'Basear a avaliação em uma impressão consolidada no início do ano.',
                        ],
                        'correct_option' => 'Usar registros periódicos, critérios definidos e revisão com base em evidências variadas.',
                        'explanation' => 'Registros e critérios consistentes ampliam a visão do conjunto e reduzem a força de hipóteses iniciais.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Hipótese que domina a apuração',
                        'scenario' => 'Uma unidade recebe reclamação sobre mau atendimento e, antes de ouvir todas as pessoas envolvidas, a chefia decide que o problema ocorreu porque um servidor "já tem histórico difícil".',
                        'options' => [
                            'Suspender conclusões, ouvir diferentes versões e revisar fatos com critérios definidos.',
                            'Confirmar rapidamente a hipótese e aplicar medida corretiva.',
                            'Consultar apenas colegas que já concordam com a chefia.',
                            'Encerrar o caso porque a reputação anterior basta.',
                        ],
                        'correct_option' => 'Suspender conclusões, ouvir diferentes versões e revisar fatos com critérios definidos.',
                        'feedback_correct' => 'A conduta evita julgamento apressado e fortalece imparcialidade no tratamento do caso.',
                        'feedback_incorrect' => 'Confirmar a hipótese sem análise ampla pode gerar injustiça e enfraquecer a credibilidade institucional.',
                        'reflection' => 'Quais dados ainda faltam para que a decisão seja equilibrada?',
                        'recommended_conduct' => 'Mapear fatos, ouvir as partes, buscar evidências variadas e registrar fundamentos com clareza.',
                    ],
                    [
                        'title' => 'Primeira impressão no atendimento',
                        'scenario' => 'Ao receber um usuário mais nervoso, o atendente conclui que ele será agressivo e passa a responder de forma defensiva durante toda a conversa.',
                        'options' => [
                            'Reconhecer a impressão inicial, ajustar a postura e retomar o atendimento com escuta e linguagem objetiva.',
                            'Encerrar preventivamente o diálogo sempre que houver tensão inicial.',
                            'Presumir que nervosismo e agressividade são equivalentes.',
                            'Transferir o atendimento sem qualquer tentativa de mediação.',
                        ],
                        'correct_option' => 'Reconhecer a impressão inicial, ajustar a postura e retomar o atendimento com escuta e linguagem objetiva.',
                        'feedback_correct' => 'A atitude reduz escalada desnecessária e ajuda a separar emoção momentânea de risco efetivo.',
                        'feedback_incorrect' => 'Quando a impressão inicial domina toda a interação, a própria postura institucional pode agravar o problema.',
                        'reflection' => 'Minha leitura inicial está sendo testada ou simplesmente confirmada pela forma como conduzo a conversa?',
                        'recommended_conduct' => 'Usar linguagem calma, checar fatos, evitar conclusões precipitadas e recorrer a apoio apenas quando houver fundamento concreto.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés de autoridade e participação crítica',
                'bias_category' => 'Viés de autoridade',
                'icon' => 'shield',
                'summary' => 'Discute o peso excessivo atribuído à fala de quem ocupa posição hierárquica ou de prestígio.',
                'description' => 'O objetivo é fortalecer ambiente em que respeito à hierarquia conviva com análise crítica, segurança psicológica e responsabilidade.',
                'lesson_title' => 'Aprenda: hierarquia, influência e análise responsável',
                'lesson_excerpt' => 'A experiência e a função de liderança são relevantes, mas não devem impedir perguntas, checagens e participação qualificada.',
                'lesson_paragraphs' => [
                    'O viés de autoridade ocorre quando uma informação recebe aceitação automática porque vem de alguém com cargo, reputação ou status elevado.',
                    'Em instituições, isso pode reduzir questionamentos saudáveis, inibir correções e concentrar poder interpretativo em poucas vozes.',
                    'Respeitar a hierarquia não significa abrir mão da análise crítica. Ambientes seguros permitem discordância respeitosa, revisão de dados e contribuição técnica de diferentes níveis.',
                    'Interromper esse viés exige perguntar quais evidências sustentam a orientação e se a decisão continuaria válida se viesse de alguém em outra posição.',
                    'Boas práticas incluem registrar fundamentos, estimular dúvidas qualificadas e reconhecer contribuições técnicas independentemente do cargo ocupado.',
                ],
                'quiz_intro' => 'Estas questões ajudam a refletir sobre como a hierarquia pode influenciar decisões além do necessário.',
                'questions' => [
                    [
                        'prompt' => 'Em uma reunião, todos concordam rapidamente com a chefia, embora dados apresentados por outro setor indiquem necessidade de revisão. Qual cuidado é importante?',
                        'options' => [
                            'Abrir espaço para analisar evidências e perguntas antes de confirmar a decisão.',
                            'Manter a concordância imediata para preservar a hierarquia.',
                            'Ignorar os dados do outro setor para evitar desgaste.',
                            'Registrar apenas a conclusão final, sem debate.',
                        ],
                        'correct_option' => 'Abrir espaço para analisar evidências e perguntas antes de confirmar a decisão.',
                        'explanation' => 'A hierarquia pode orientar, mas não deve impedir checagem crítica. Debate qualificado melhora a decisão institucional.',
                    ],
                    [
                        'prompt' => 'Um usuário questiona um procedimento, mas o atendente diz que está correto apenas porque "foi assim que o superior mandou". O que falta nessa resposta?',
                        'options' => [
                            'Explicação fundamentada sobre o procedimento e abertura para orientação adequada.',
                            'Maior firmeza para encerrar a conversa.',
                            'Menção a mais nomes de autoridade para convencer o usuário.',
                            'Transferência automática para outro setor.',
                        ],
                        'correct_option' => 'Explicação fundamentada sobre o procedimento e abertura para orientação adequada.',
                        'explanation' => 'Autoridade institucional deve vir acompanhada de fundamento e transparência, especialmente no atendimento ao público.',
                    ],
                    [
                        'prompt' => 'Por que equipes com segurança psicológica tendem a reduzir viés de autoridade?',
                        'options' => [
                            'Porque as pessoas se sentem mais capazes de questionar e complementar decisões com respeito.',
                            'Porque eliminam qualquer referência à liderança.',
                            'Porque substituem critérios por opiniões individuais.',
                            'Porque deixam de registrar responsabilidades.',
                        ],
                        'correct_option' => 'Porque as pessoas se sentem mais capazes de questionar e complementar decisões com respeito.',
                        'explanation' => 'Segurança psicológica favorece revisão crítica e aprendizado sem desorganizar responsabilidades.',
                    ],
                    [
                        'prompt' => 'Uma decisão é tomada com base na opinião de alguém muito respeitado, mas sem análise documental suficiente. Qual risco surge?',
                        'options' => [
                            'A autoridade da fonte pode substituir a qualidade da evidência.',
                            'Nenhum, pois prestígio garante correção.',
                            'A documentação se torna dispensável.',
                            'A revisão posterior deixa de ter valor.',
                        ],
                        'correct_option' => 'A autoridade da fonte pode substituir a qualidade da evidência.',
                        'explanation' => 'Prestígio não elimina a necessidade de evidências. Revisão documental continua essencial.',
                    ],
                    [
                        'prompt' => 'Qual prática fortalece participação crítica sem desrespeitar hierarquia?',
                        'options' => [
                            'Solicitar critérios, dados e espaço para dúvidas de forma objetiva e respeitosa.',
                            'Contestar tudo de maneira confrontativa.',
                            'Silenciar dúvidas para não parecer resistência.',
                            'Confiar apenas em conversas informais após a reunião.',
                        ],
                        'correct_option' => 'Solicitar critérios, dados e espaço para dúvidas de forma objetiva e respeitosa.',
                        'explanation' => 'Questionamento respeitoso e baseado em dados ajuda a conciliar liderança, responsabilidade e análise qualificada.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Ordem sem fundamento claro',
                        'scenario' => 'Um gestor determina mudança no fluxo de atendimento sem apresentar critérios, embora a equipe identifique risco de prejudicar usuários com maior vulnerabilidade.',
                        'options' => [
                            'Apresentar respeitosamente os riscos, solicitar fundamentos e propor revisão do fluxo com dados.',
                            'Executar imediatamente e discutir apenas depois se houver reclamação.',
                            'Ignorar a orientação por conta própria.',
                            'Compartilhar descontentamento informalmente, sem levar o tema ao gestor.',
                        ],
                        'correct_option' => 'Apresentar respeitosamente os riscos, solicitar fundamentos e propor revisão do fluxo com dados.',
                        'feedback_correct' => 'A conduta combina respeito institucional com responsabilidade técnica e atenção ao impacto sobre usuários.',
                        'feedback_incorrect' => 'Cumprir sem análise ou apenas reclamar informalmente não fortalece a qualidade da decisão.',
                        'reflection' => 'Como levar uma discordância técnica sem personalizar o debate?',
                        'recommended_conduct' => 'Levar dados, apontar impactos concretos, formular alternativas e registrar a revisão com clareza.',
                    ],
                    [
                        'title' => 'Silêncio na reunião',
                        'scenario' => 'Durante uma reunião, uma profissional percebe inconsistência em dados apresentados por liderança reconhecida, mas hesita em falar por receio de parecer desrespeitosa.',
                        'options' => [
                            'Fazer uma pergunta técnica e objetiva, focando nos dados e na melhoria da decisão.',
                            'Permanecer em silêncio e comentar depois apenas com colegas próximos.',
                            'Corrigir a liderança de forma irônica para chamar atenção.',
                            'Desconsiderar a inconsistência, já que a liderança tem mais experiência.',
                        ],
                        'correct_option' => 'Fazer uma pergunta técnica e objetiva, focando nos dados e na melhoria da decisão.',
                        'feedback_correct' => 'Perguntas claras e respeitosas ajudam a corrigir rumos sem romper a relação institucional.',
                        'feedback_incorrect' => 'O silêncio pode permitir que erro relevante avance e prejudique a qualidade do trabalho.',
                        'reflection' => 'Quais barreiras impedem a equipe de contribuir criticamente para decisões importantes?',
                        'recommended_conduct' => 'Promover espaço para perguntas técnicas, reconhecer contribuições e valorizar revisão baseada em evidências.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés de aparência e percepções imediatas',
                'bias_category' => 'Viés de aparência',
                'icon' => 'eye',
                'summary' => 'Mostra como roupa, corpo, traços, tatuagens ou estilo podem influenciar indevidamente percepções de capacidade e confiabilidade.',
                'description' => 'A proposta reforça que o atendimento e a avaliação profissional devem se apoiar em conduta, competência e critérios institucionais.',
                'lesson_title' => 'Aprenda: aparência, primeira impressão e respeito',
                'lesson_excerpt' => 'A aparência costuma acionar impressões rápidas, mas essas impressões não devem substituir análise profissional ou acolhimento digno.',
                'lesson_paragraphs' => [
                    'O viés de aparência ocorre quando atributos visíveis, como estilo, vestimenta, corpo ou marcas corporais, ganham peso excessivo na interpretação de caráter, capacidade ou intenção.',
                    'Primeiras impressões fazem parte da experiência humana, mas em contextos institucionais precisam ser revisadas para não se tornarem atalho injusto.',
                    'No trabalho e no atendimento, esse viés pode afetar tempo de escuta, tom de voz, nível de confiança e oportunidades de exposição profissional.',
                    'Interromper o processo exige perguntar: que evidência concreta sustenta minha leitura além da aparência? Estou confundindo forma com conteúdo?',
                    'Boas práticas incluem foco em critérios funcionais, linguagem respeitosa, revisão de padrões estéticos implícitos e valorização da diversidade de apresentação pessoal.',
                ],
                'quiz_intro' => 'As situações abaixo exploram o impacto de primeiras impressões baseadas em aparência.',
                'questions' => [
                    [
                        'prompt' => 'Um candidato é avaliado como menos profissional por usar um estilo visual diferente do padrão da equipe, embora atenda aos requisitos da vaga. O que isso sugere?',
                        'options' => [
                            'Possível viés de aparência interferindo na análise técnica.',
                            'Uma conclusão objetiva sobre competência.',
                            'Critério suficiente para recusar qualquer candidatura.',
                            'Ausência de impacto institucional, pois é questão estética.',
                        ],
                        'correct_option' => 'Possível viés de aparência interferindo na análise técnica.',
                        'explanation' => 'Quando estilo visual pesa mais que critérios profissionais, a decisão pode refletir viés e não avaliação justa.',
                    ],
                    [
                        'prompt' => 'No atendimento, uma pessoa com tatuagens recebe explicações mais secas e menos acolhedoras. Qual princípio deve orientar a revisão dessa prática?',
                        'options' => [
                            'O atendimento deve ser respeitoso e equivalente, independentemente da aparência.',
                            'A informalidade visual justifica menor acolhimento.',
                            'A pessoa deve provar mais seriedade para receber atenção.',
                            'Diferenças no atendimento são inevitáveis e não precisam de revisão.',
                        ],
                        'correct_option' => 'O atendimento deve ser respeitoso e equivalente, independentemente da aparência.',
                        'explanation' => 'A aparência não deve afetar dignidade, clareza das informações ou qualidade do atendimento institucional.',
                    ],
                    [
                        'prompt' => 'Uma profissional é considerada "menos confiável" por não seguir o estilo de roupa mais comum na chefia. O que pode ajudar a reduzir esse viés?',
                        'options' => [
                            'Retomar critérios ligados ao trabalho realizado e não a preferências estéticas implícitas.',
                            'Exigir alinhamento completo ao estilo pessoal da liderança.',
                            'Evitar promover perfis visualmente diferentes.',
                            'Usar apenas impressões subjetivas da equipe.',
                        ],
                        'correct_option' => 'Retomar critérios ligados ao trabalho realizado e não a preferências estéticas implícitas.',
                        'explanation' => 'Confiabilidade profissional deve ser avaliada por conduta, consistência e resultados, e não por aderência a um padrão visual informal.',
                    ],
                    [
                        'prompt' => 'Qual pergunta ajuda a revisar uma impressão baseada em aparência?',
                        'options' => [
                            'Tenho dados concretos sobre a atuação da pessoa ou estou reagindo à imagem que ela projeta?',
                            'Quem se veste como a maioria é sempre mais confiável?',
                            'A aparência deve ser o principal filtro em contextos públicos?',
                            'É melhor evitar qualquer pessoa que fuja ao padrão visual do setor?',
                        ],
                        'correct_option' => 'Tenho dados concretos sobre a atuação da pessoa ou estou reagindo à imagem que ela projeta?',
                        'explanation' => 'A pergunta ajuda a separar evidência de impressão imediata, o que reduz julgamentos automáticos.',
                    ],
                    [
                        'prompt' => 'Revisar padrões visuais implícitos em seleção e atendimento é importante porque:',
                        'options' => [
                            'Amplia equidade e evita que estética seja confundida com mérito ou respeito.',
                            'Elimina qualquer necessidade de critérios objetivos.',
                            'Substitui toda avaliação técnica.',
                            'É relevante apenas para comunicação externa.',
                        ],
                        'correct_option' => 'Amplia equidade e evita que estética seja confundida com mérito ou respeito.',
                        'explanation' => 'Aparência influencia percepções rápidas; revisar esse efeito protege a justiça nas interações institucionais.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Primeira impressão no balcão',
                        'scenario' => 'Um usuário chega com roupas simples e visual pouco convencional. O atendente reduz a explicação, presumindo que ele não entenderá as orientações completas.',
                        'options' => [
                            'Retomar o atendimento com linguagem clara e completa, oferecendo o mesmo nível de informação dado a qualquer usuário.',
                            'Manter a explicação resumida para poupar tempo.',
                            'Transferir o atendimento para outro colega sem explicar o motivo.',
                            'Pedir que o usuário volte acompanhado.',
                        ],
                        'correct_option' => 'Retomar o atendimento com linguagem clara e completa, oferecendo o mesmo nível de informação dado a qualquer usuário.',
                        'feedback_correct' => 'A medida reafirma isonomia e evita que a aparência determine acesso a informação e direitos.',
                        'feedback_incorrect' => 'Explicações reduzidas podem prejudicar compreensão e reforçar tratamento desigual.',
                        'reflection' => 'Que mensagens sobre valor e pertencimento o atendimento transmite quando parte de uma aparência presumida?',
                        'recommended_conduct' => 'Oferecer atendimento integral, checar compreensão com respeito e evitar presumir capacidade pela aparência.',
                    ],
                    [
                        'title' => 'Estilo e visibilidade profissional',
                        'scenario' => 'Uma servidora competente deixa de ser lembrada para representar a unidade em eventos externos porque sua aparência foge do padrão considerado "mais institucional" pelo grupo.',
                        'options' => [
                            'Questionar o critério adotado e reposicionar a escolha com base em competência e atribuição.',
                            'Aceitar o padrão visual como indicador natural de representação.',
                            'Sugeri-la apenas para funções internas, sem exposição externa.',
                            'Pedir que ela adapte totalmente o estilo antes de qualquer convite.',
                        ],
                        'correct_option' => 'Questionar o critério adotado e reposicionar a escolha com base em competência e atribuição.',
                        'feedback_correct' => 'A ação ajuda a impedir que preferências estéticas informais limitem reconhecimento e oportunidades.',
                        'feedback_incorrect' => 'Vincular visibilidade profissional a um padrão visual restrito pode excluir perfis diversos sem justificativa funcional.',
                        'reflection' => 'Quais padrões estéticos informais estão operando como filtro de legitimidade?',
                        'recommended_conduct' => 'Usar critérios funcionais de representação, revisar preferências implícitas e valorizar pluralidade de apresentação pessoal.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés socioeconômico e acesso institucional',
                'bias_category' => 'Viés socioeconômico',
                'icon' => 'briefcase',
                'summary' => 'Examina como renda presumida, endereço, forma de vestir e repertório social podem influenciar tratamento e expectativas.',
                'description' => 'O módulo reforça que dignidade, acesso e reconhecimento não devem depender de marcadores socioeconômicos.',
                'lesson_title' => 'Aprenda: contexto socioeconômico, dignidade e acesso',
                'lesson_excerpt' => 'Pessoas com trajetórias socioeconômicas distintas podem ser tratadas de forma desigual quando sinais de classe passam a orientar o atendimento e as decisões.',
                'lesson_paragraphs' => [
                    'O viés socioeconômico aparece quando se atribuem competência, honestidade, comprometimento ou interesse com base em sinais percebidos de renda, escolaridade, endereço ou consumo.',
                    'No trabalho, esse viés pode afetar seleção, acolhimento, avaliação de linguagem e interpretação sobre quem "combina" com determinados espaços.',
                    'No atendimento ao público, ele pode aparecer em pressa, paternalismo excessivo ou redução da qualidade da informação oferecida a pessoas percebidas como mais vulneráveis.',
                    'Interromper esse viés requer separar necessidades objetivas de suposições sobre mérito, valor ou capacidade. A dignidade não depende de condição econômica.',
                    'Boas práticas incluem linguagem clara para todos, acolhimento sem condescendência, revisão de barreiras de acesso e uso de critérios objetivos nos processos internos.',
                ],
                'quiz_intro' => 'As perguntas convidam à revisão de práticas em que sinais de classe podem influenciar decisões.',
                'questions' => [
                    [
                        'prompt' => 'Uma pessoa usuária é tratada com menor cordialidade porque aparenta vir de contexto social mais vulnerável. O que essa situação revela?',
                        'options' => [
                            'Possível viés socioeconômico afetando a qualidade do atendimento.',
                            'Uma resposta neutra às limitações do serviço.',
                            'Uma forma adequada de manter objetividade.',
                            'Uma diferença inevitável entre perfis de público.',
                        ],
                        'correct_option' => 'Possível viés socioeconômico afetando a qualidade do atendimento.',
                        'explanation' => 'Quando sinais de classe alteram o nível de respeito ou atenção, há impacto direto sobre equidade institucional.',
                    ],
                    [
                        'prompt' => 'Durante seleção, um avaliador comenta que um candidato de bairro periférico talvez não "se adapte ao ambiente". Qual cuidado é mais adequado?',
                        'options' => [
                            'Questionar o comentário e retomar a análise com base em requisitos e evidências.',
                            'Usar o endereço como critério informal de compatibilidade.',
                            'Priorizar perfis de contextos sociais mais próximos da equipe atual.',
                            'Encerrar a avaliação sem discutir o comentário.',
                        ],
                        'correct_option' => 'Questionar o comentário e retomar a análise com base em requisitos e evidências.',
                        'explanation' => 'Endereço ou origem social não devem substituir critérios profissionais. A fala pode refletir estereótipos socioeconômicos.',
                    ],
                    [
                        'prompt' => 'Qual atitude ajuda a reduzir viés socioeconômico no atendimento ao público?',
                        'options' => [
                            'Oferecer a mesma clareza, tempo de explicação e respeito a todas as pessoas.',
                            'Simplificar automaticamente a informação para quem parece ter menor escolaridade.',
                            'Evitar aprofundar orientações para não constranger usuários.',
                            'Atender com prioridade apenas quem demonstra maior repertório formal.',
                        ],
                        'correct_option' => 'Oferecer a mesma clareza, tempo de explicação e respeito a todas as pessoas.',
                        'explanation' => 'Clareza e respeito são direitos universais. Ajustes de linguagem podem ser feitos sem reduzir qualidade ou presumir incapacidade.',
                    ],
                    [
                        'prompt' => 'Uma equipe interpreta atraso pontual de um estagiário como falta de compromisso sem considerar dificuldade de transporte do território em que vive. O que essa análise pode deixar de lado?',
                        'options' => [
                            'O contexto socioeconômico e estrutural que influencia acesso e deslocamento.',
                            'A obrigação de sempre ignorar atrasos.',
                            'A necessidade de qualquer registro de frequência.',
                            'A importância de padrões mínimos de convivência.',
                        ],
                        'correct_option' => 'O contexto socioeconômico e estrutural que influencia acesso e deslocamento.',
                        'explanation' => 'Considerar contexto não elimina responsabilidade, mas produz análise mais justa e soluções mais adequadas.',
                    ],
                    [
                        'prompt' => 'Por que linguagem clara e não paternalista é importante em contextos de desigualdade socioeconômica?',
                        'options' => [
                            'Porque promove acesso real à informação sem reduzir autonomia da pessoa.',
                            'Porque substitui qualquer revisão de processo institucional.',
                            'Porque dispensa o dever de escuta ativa.',
                            'Porque deve ser usada apenas com alguns públicos.',
                        ],
                        'correct_option' => 'Porque promove acesso real à informação sem reduzir autonomia da pessoa.',
                        'explanation' => 'Acolher com clareza não significa tratar a pessoa como incapaz. O objetivo é garantir compreensão com respeito.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Atendimento apressado',
                        'scenario' => 'Uma usuária chega com documentos em pastas simples e relata dificuldade para entender um procedimento. O atendente resume a orientação e passa para a próxima pessoa rapidamente.',
                        'options' => [
                            'Retomar o atendimento com calma, linguagem acessível e checagem respeitosa da compreensão.',
                            'Manter a explicação curta, presumindo que a usuária não avançará no processo.',
                            'Solicitar que a usuária volte acompanhada de alguém com mais estudo.',
                            'Transferir o caso automaticamente para outro setor.',
                        ],
                        'correct_option' => 'Retomar o atendimento com calma, linguagem acessível e checagem respeitosa da compreensão.',
                        'feedback_correct' => 'A conduta protege autonomia, acesso à informação e dignidade no atendimento.',
                        'feedback_incorrect' => 'Resumir por suposição pode ampliar barreiras institucionais para quem já enfrenta desigualdades de acesso.',
                        'reflection' => 'Estou simplificando a linguagem para ampliar acesso ou reduzindo o conteúdo por presumir incapacidade?',
                        'recommended_conduct' => 'Explicar com clareza, confirmar entendimento com respeito e oferecer os mesmos recursos informativos disponíveis aos demais usuários.',
                    ],
                    [
                        'title' => 'Origem social como filtro',
                        'scenario' => 'Em discussão sobre uma vaga interna, alguém afirma que uma candidata "não terá o perfil do setor" porque sua trajetória profissional começou em funções operacionais e não em espaços prestigiados.',
                        'options' => [
                            'Questionar a associação e redirecionar o debate para competências, resultados e potencial de desenvolvimento.',
                            'Aceitar a impressão como forma de manter padrão do setor.',
                            'Considerar a trajetória anterior prova suficiente de inadequação.',
                            'Evitar o tema para não tensionar a reunião.',
                        ],
                        'correct_option' => 'Questionar a associação e redirecionar o debate para competências, resultados e potencial de desenvolvimento.',
                        'feedback_correct' => 'A resposta evita que marcadores de classe e prestígio substituam mérito e capacidade demonstrada.',
                        'feedback_incorrect' => 'Sem revisão crítica, trajetórias não tradicionais podem ser descartadas por estereótipos socioeconômicos.',
                        'reflection' => 'Quais sinais de status estão sendo confundidos com competência?',
                        'recommended_conduct' => 'Avaliar experiência, resultados e potencial com critérios claros, sem transformar origem social em barreira implícita.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés linguístico e respeito a sotaques',
                'bias_category' => 'Viés linguístico/sotaque',
                'icon' => 'message-circle',
                'summary' => 'Mostra como sotaques, regionalismos e modos de fala podem influenciar percepções de competência e credibilidade.',
                'description' => 'O módulo fortalece a ideia de que comunicação respeitosa deve acolher diversidade linguística sem confundir variação com incapacidade.',
                'lesson_title' => 'Aprenda: linguagem, sotaque e escuta qualificada',
                'lesson_excerpt' => 'Variações linguísticas fazem parte da diversidade cultural e não devem ser usadas como sinal automático de menor preparo.',
                'lesson_paragraphs' => [
                    'O viés linguístico surge quando sotaques, regionalismos, ritmo de fala ou escolhas vocabulares passam a influenciar a percepção de inteligência, educação formal ou competência.',
                    'No trabalho, esse viés pode afetar quem é visto como apto para representar a instituição, conduzir reuniões ou atender determinados públicos.',
                    'No atendimento, ele pode aparecer em impaciência, correções desnecessárias, piadas ou simplificações excessivas que reduzem a dignidade do diálogo.',
                    'Interromper esse viés exige focar no conteúdo da fala e ajustar escuta ativa, evitando associar variação linguística a valor pessoal ou profissional.',
                    'Boas práticas incluem respeito à diversidade regional, clareza sem ridicularização e valorização de diferentes formas de expressão no espaço institucional.',
                ],
                'quiz_intro' => 'As perguntas tratam de situações em que sotaque e modo de falar podem acionar interpretações automáticas.',
                'questions' => [
                    [
                        'prompt' => 'Uma profissional é menos lembrada para apresentar trabalhos porque seu sotaque é visto como "menos formal". O que esse critério revela?',
                        'options' => [
                            'Possível viés linguístico, ao associar forma de falar a menor capacidade de representação.',
                            'Uma avaliação neutra sobre conteúdo técnico.',
                            'Um requisito obrigatório de padronização institucional.',
                            'Ausência de qualquer impacto sobre inclusão.',
                        ],
                        'correct_option' => 'Possível viés linguístico, ao associar forma de falar a menor capacidade de representação.',
                        'explanation' => 'Sotaque não define competência. Quando ele vira filtro implícito, a instituição pode limitar vozes legítimas.',
                    ],
                    [
                        'prompt' => 'No atendimento, um usuário é interrompido diversas vezes para correção de fala, embora a mensagem esteja clara. Qual conduta seria mais adequada?',
                        'options' => [
                            'Priorizar a compreensão do conteúdo e responder com respeito, sem ridicularizar a forma de expressão.',
                            'Corrigir cada termo regional para padronizar a conversa.',
                            'Pedir que o usuário fale "como a norma manda" antes de prosseguir.',
                            'Encerrar o diálogo se a fala não seguir o padrão esperado.',
                        ],
                        'correct_option' => 'Priorizar a compreensão do conteúdo e responder com respeito, sem ridicularizar a forma de expressão.',
                        'explanation' => 'A função institucional é garantir entendimento e respeito, não hierarquizar modos de falar.',
                    ],
                    [
                        'prompt' => 'Por que piadas sobre sotaque em equipe merecem atenção?',
                        'options' => [
                            'Porque podem reforçar exclusão, constrangimento e silenciamento de participação.',
                            'Porque são sempre neutras e melhoram o clima.',
                            'Porque servem para uniformizar a comunicação.',
                            'Porque só importam quando há denúncia formal.',
                        ],
                        'correct_option' => 'Porque podem reforçar exclusão, constrangimento e silenciamento de participação.',
                        'explanation' => 'Mesmo quando parecem leves, piadas repetidas podem criar ambiente de desvalorização e afastamento.',
                    ],
                    [
                        'prompt' => 'Qual pergunta ajuda a revisar viés linguístico numa avaliação?',
                        'options' => [
                            'Estou avaliando a qualidade da contribuição ou minha familiaridade com esse modo de falar?',
                            'Quem fala como a chefia sempre comunica melhor?',
                            'Regionalismos devem ser excluídos de qualquer interação institucional?',
                            'É mais seguro confiar apenas em quem usa um padrão único de fala?',
                        ],
                        'correct_option' => 'Estou avaliando a qualidade da contribuição ou minha familiaridade com esse modo de falar?',
                        'explanation' => 'A pergunta desloca o foco da familiaridade para o mérito do conteúdo e da comunicação efetiva.',
                    ],
                    [
                        'prompt' => 'Em apresentações públicas, o que mais fortalece inclusão linguística?',
                        'options' => [
                            'Valorizar clareza, conteúdo e respeito, sem transformar sotaque em critério de exclusão.',
                            'Permitir falar apenas quem possui sotaque próximo ao padrão dominante.',
                            'Exigir neutralização total de marcas regionais.',
                            'Evitar profissionais de regiões diferentes em exposições públicas.',
                        ],
                        'correct_option' => 'Valorizar clareza, conteúdo e respeito, sem transformar sotaque em critério de exclusão.',
                        'explanation' => 'A diversidade linguística pode coexistir com comunicação institucional clara e qualificada.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Sotaque como filtro de representação',
                        'scenario' => 'Uma servidora preparada deixa de ser indicada para um evento porque parte da equipe afirma que o público entenderá melhor alguém com sotaque "mais neutro".',
                        'options' => [
                            'Reorientar a decisão para conteúdo, preparo e clareza, rejeitando o sotaque como filtro implícito.',
                            'Aceitar o argumento para preservar a imagem externa.',
                            'Indicar a servidora apenas para funções internas.',
                            'Pedir que ela treine para eliminar marcas regionais antes de participar.',
                        ],
                        'correct_option' => 'Reorientar a decisão para conteúdo, preparo e clareza, rejeitando o sotaque como filtro implícito.',
                        'feedback_correct' => 'A conduta protege diversidade regional e impede que familiaridade sonora substitua mérito.',
                        'feedback_incorrect' => 'Transformar sotaque em barreira de representação reforça exclusão e empobrece a pluralidade institucional.',
                        'reflection' => 'Que ideia de legitimidade está sendo associada a um único modo de falar?',
                        'recommended_conduct' => 'Adotar critérios de representação focados em conteúdo, preparo e comunicação respeitosa.',
                    ],
                    [
                        'title' => 'Correção desnecessária no atendimento',
                        'scenario' => 'Um atendente corrige repetidamente a forma de falar de um usuário, embora compreenda perfeitamente sua solicitação.',
                        'options' => [
                            'Intervir para recentrar a conversa na demanda do usuário e reforçar respeito à diversidade linguística.',
                            'Permitir as correções porque ajudam a padronizar o serviço.',
                            'Solicitar que o usuário retorne com alguém que fale de outro modo.',
                            'Encerrar rapidamente a conversa para evitar desconforto.',
                        ],
                        'correct_option' => 'Intervir para recentrar a conversa na demanda do usuário e reforçar respeito à diversidade linguística.',
                        'feedback_correct' => 'A intervenção protege a dignidade do usuário e reafirma foco institucional na solução da demanda.',
                        'feedback_incorrect' => 'Correções desnecessárias podem humilhar, afastar e desviar o atendimento do que realmente importa.',
                        'reflection' => 'Estamos facilitando o acesso à informação ou exigindo conformidade linguística desnecessária?',
                        'recommended_conduct' => 'Priorizar compreensão, orientar com clareza e evitar comentários sobre sotaque ou modo de falar quando não forem necessários.',
                    ],
                ],
            ],
            [
                'module_title' => 'Viés contra pessoas com deficiência e acessibilidade',
                'bias_category' => 'Viés contra pessoas com deficiência',
                'icon' => 'accessibility',
                'summary' => 'Reflete sobre barreiras atitudinais, paternalismo e pressupostos sobre autonomia, comunicação e capacidade.',
                'description' => 'O módulo reforça a centralidade da acessibilidade, da autonomia e da remoção de barreiras no ambiente institucional.',
                'lesson_title' => 'Aprenda: deficiência, autonomia e barreiras atitudinais',
                'lesson_excerpt' => 'Pessoas com deficiência enfrentam não apenas barreiras físicas e tecnológicas, mas também expectativas reduzidas e atitudes paternalistas.',
                'lesson_paragraphs' => [
                    'O viés contra pessoas com deficiência aparece quando se presume, sem base, menor autonomia, produtividade, capacidade de decisão ou necessidade de tutela permanente.',
                    'Muitas dificuldades não decorrem da deficiência em si, mas de barreiras arquitetônicas, comunicacionais, tecnológicas e atitudinais presentes no ambiente institucional.',
                    'No trabalho e no atendimento, esse viés pode se manifestar em fala dirigida a acompanhantes, exclusão de tarefas estratégicas, sobreproteção e ausência de adaptações razoáveis.',
                    'Interromper esse padrão exige perguntar diretamente à pessoa sobre suas preferências de apoio, garantir acessibilidade e evitar substituir sua voz.',
                    'Boas práticas incluem desenho acessível de processos, linguagem respeitosa, foco em autonomia e eliminação contínua de barreiras.',
                ],
                'quiz_intro' => 'As perguntas ajudam a revisar situações em que barreiras atitudinais podem comprometer inclusão e autonomia.',
                'questions' => [
                    [
                        'prompt' => 'Ao atender uma pessoa com deficiência, o servidor fala apenas com o acompanhante, mesmo quando a pessoa usuária responde normalmente. Qual é o problema dessa conduta?',
                        'options' => [
                            'Ela pode desconsiderar autonomia e voz da própria pessoa atendida.',
                            'É a forma correta de acelerar o atendimento.',
                            'Mostra cuidado obrigatório em qualquer situação.',
                            'Evita erros de comunicação e deve ser mantida sempre.',
                        ],
                        'correct_option' => 'Ela pode desconsiderar autonomia e voz da própria pessoa atendida.',
                        'explanation' => 'O atendimento deve ser dirigido prioritariamente à própria pessoa, com apoio adicional quando solicitado ou necessário.',
                    ],
                    [
                        'prompt' => 'Uma profissional com deficiência não é convidada para projeto importante porque a chefia presume que a atividade seria cansativa para ela. Qual cuidado é mais adequado?',
                        'options' => [
                            'Conversar com a profissional, verificar adaptações necessárias e decidir com base em critérios e autonomia.',
                            'Excluir preventivamente para protegê-la.',
                            'Designar apenas tarefas mais simples para evitar risco.',
                            'Aguardar que ela peça espontaneamente para participar.',
                        ],
                        'correct_option' => 'Conversar com a profissional, verificar adaptações necessárias e decidir com base em critérios e autonomia.',
                        'explanation' => 'Proteção sem escuta pode virar exclusão. A decisão deve considerar autonomia, condições de acessibilidade e critérios objetivos.',
                    ],
                    [
                        'prompt' => 'Qual afirmação está mais alinhada a uma perspectiva inclusiva?',
                        'options' => [
                            'Acessibilidade é responsabilidade institucional contínua, não favor individual.',
                            'Adaptações devem ocorrer apenas quando forem simples e não demandarem planejamento.',
                            'Pessoas com deficiência precisam se adaptar ao fluxo já existente.',
                            'Acessibilidade importa apenas em espaços físicos.',
                        ],
                        'correct_option' => 'Acessibilidade é responsabilidade institucional contínua, não favor individual.',
                        'explanation' => 'Acessibilidade envolve compromisso institucional e planejamento de processos, ambientes e comunicação.',
                    ],
                    [
                        'prompt' => 'No atendimento, por que é inadequado presumir incapacidade de compreensão sem checar necessidades reais da pessoa?',
                        'options' => [
                            'Porque isso reforça paternalismo e pode reduzir autonomia indevidamente.',
                            'Porque toda pessoa compreende exatamente do mesmo modo.',
                            'Porque adaptações nunca são necessárias.',
                            'Porque checagem de apoio é proibida.',
                        ],
                        'correct_option' => 'Porque isso reforça paternalismo e pode reduzir autonomia indevidamente.',
                        'explanation' => 'O caminho adequado é perguntar como apoiar e garantir recursos acessíveis, não presumir incapacidade.',
                    ],
                    [
                        'prompt' => 'Qual prática ajuda a reduzir viés contra pessoas com deficiência no trabalho?',
                        'options' => [
                            'Planejar adaptações, escutar preferências e distribuir oportunidades com base em competência.',
                            'Evitar designar atividades estratégicas para prevenir dificuldades.',
                            'Falar por elas em espaços públicos sempre que possível.',
                            'Centralizar decisões de acessibilidade apenas na boa vontade individual.',
                        ],
                        'correct_option' => 'Planejar adaptações, escutar preferências e distribuir oportunidades com base em competência.',
                        'explanation' => 'Inclusão depende de acessibilidade planejada, escuta ativa e reconhecimento de capacidade com apoios adequados.',
                    ],
                ],
                'case_studies' => [
                    [
                        'title' => 'Atendimento dirigido ao acompanhante',
                        'scenario' => 'Uma pessoa com deficiência chega ao balcão acompanhada. O atendente passa a fazer todas as perguntas ao acompanhante, embora a usuária demonstre compreender e queira falar por si.',
                        'options' => [
                            'Redirecionar a conversa à usuária, oferecendo apoio adicional apenas conforme necessidade ou preferência informada.',
                            'Manter a fala com o acompanhante para agilizar o processo.',
                            'Encerrar o atendimento e remarcar para outro momento.',
                            'Pedir que o acompanhante assine tudo sem consultar a usuária.',
                        ],
                        'correct_option' => 'Redirecionar a conversa à usuária, oferecendo apoio adicional apenas conforme necessidade ou preferência informada.',
                        'feedback_correct' => 'A conduta reforça autonomia, dignidade e foco na pessoa titular da demanda.',
                        'feedback_incorrect' => 'Ignorar a voz da usuária reduz autonomia e pode configurar barreira atitudinal importante.',
                        'reflection' => 'Estou oferecendo apoio ou substituindo a pessoa naquilo que ela pode e deseja conduzir?',
                        'recommended_conduct' => 'Dirigir-se prioritariamente à pessoa, perguntar sobre apoios necessários e assegurar comunicação acessível.',
                    ],
                    [
                        'title' => 'Projeto sem acessibilidade planejada',
                        'scenario' => 'Uma equipe organiza curso interno e decide não convidar uma servidora com deficiência porque o material ainda não está acessível e "daria muito trabalho adaptar".',
                        'options' => [
                            'Replanejar o curso com acessibilidade e incluir a servidora na mesma condição de participação dos demais.',
                            'Manter a exclusão até que haja tempo sobrando na agenda.',
                            'Enviar um resumo depois, sem participação no curso.',
                            'Convidá-la apenas para a abertura simbólica.',
                        ],
                        'correct_option' => 'Replanejar o curso com acessibilidade e incluir a servidora na mesma condição de participação dos demais.',
                        'feedback_correct' => 'A resposta trata acessibilidade como responsabilidade institucional e não como concessão eventual.',
                        'feedback_incorrect' => 'Excluir por falta de adaptação transfere à pessoa o custo de uma barreira criada pelo ambiente.',
                        'reflection' => 'Quais barreiras estamos naturalizando por não planejarmos acessibilidade desde o início?',
                        'recommended_conduct' => 'Planejar recursos acessíveis desde a organização do curso e garantir participação plena com antecedência.',
                    ],
                ],
            ],
        ];
    }
}
