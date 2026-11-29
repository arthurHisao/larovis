<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\Department;
use App\Models\Message;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PublicDemoSeeder extends Seeder
{
    public function run(): void
    {
        $departments = $this->seedDepartments();
        $users = $this->seedUsers($departments);
        $posts = $this->seedPosts($users, $departments);
        $this->seedComments($posts, $users);
        $this->seedChatsAndMessages($users);

        $this->command->info('Dados de demonstração públicos gerados com sucesso.');
    }

    /**
     * @return array<string, Department>
     */
    private function seedDepartments(): array
    {
        $items = [
            ['name' => 'Tecnologia da Informação', 'slug' => 'ti'],
            ['name' => 'Recursos Humanos', 'slug' => 'rh'],
            ['name' => 'Financeiro', 'slug' => 'financeiro'],
            ['name' => 'Operações', 'slug' => 'operacoes'],
            ['name' => 'Comercial & Vendas', 'slug' => 'comercial'],
        ];

        $result = [];
        foreach ($items as $item) {
            $dept = Department::firstOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name']],
            );
            $result[$item['slug']] = $dept;
        }

        return $result;
    }

    /**
     * @param array<string, Department> $departments
     * @return array<string, User>
     */
    private function seedUsers(array $departments): array
    {
        $defaultPassword = Hash::make('12345678');

        $profiles = [
            'arthur' => [
                'name' => 'Arthur Almeida',
                'email' => 'arthur.almeida@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['ti']->id,
            ],
            'mariana' => [
                'name' => 'Mariana Silva',
                'email' => 'mariana.silva@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['rh']->id,
            ],
            'lucas' => [
                'name' => 'Lucas Mendes',
                'email' => 'lucas.mendes@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['comercial']->id,
            ],
            'ana' => [
                'name' => 'Ana Souza',
                'email' => 'ana.souza@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['rh']->id,
            ],
            'bruno' => [
                'name' => 'Bruno Reis',
                'email' => 'bruno.reis@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['financeiro']->id,
            ],
            'carlos' => [
                'name' => 'Carlos Lima',
                'email' => 'carlos.lima@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['ti']->id,
            ],
            'camila' => [
                'name' => 'Camila Rocha',
                'email' => 'camila.rocha@larovis.com',
                'password' => $defaultPassword,
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&h=200&fit=crop&crop=faces',
                'department_id' => $departments['operacoes']->id,
            ],
        ];

        $result = [];
        foreach ($profiles as $key => $data) {
            $result[$key] = User::firstOrCreate(
                ['email' => $data['email']],
                $data,
            );
        }

        return $result;
    }

    /**
     * @param array<string, User> $users
     * @param array<string, Department> $departments
     * @return array<string, Post>
     */
    private function seedPosts(array $users, array $departments): array
    {
        $climatePost = Post::firstOrCreate(
            ['title' => 'Pesquisa de Clima Organizacional'],
            [
                'user_id' => $users['mariana']->id,
                'department_id' => $departments['rh']->id,
                'content' => 'A pesquisa de clima organizacional segue aberta até sexta-feira. O preenchimento leva poucos minutos e ajuda o RH e a liderança a priorizarem melhorias no ambiente de trabalho e nos benefícios.',
                'type' => 'official',
            ],
        );

        $securityPost = Post::firstOrCreate(
            ['title' => 'Atualização da Política de Senhas e MFA'],
            [
                'user_id' => $users['carlos']->id,
                'department_id' => $departments['ti']->id,
                'content' => 'A partir da próxima semana, recomendamos a ativação da autenticação em duas etapas nas contas corporativas e a revisão de senhas antigas. Em caso de dúvida, abra um chamado com a equipe de TI.',
                'type' => 'official',
            ],
        );

        $salesPost = Post::firstOrCreate(
            ['title' => 'Resultados Comerciais do Trimestre'],
            [
                'user_id' => $users['lucas']->id,
                'department_id' => $departments['comercial']->id,
                'content' => 'Fechamos o trimestre acima da meta planejada graças ao alinhamento entre Comercial, Operações e Financeiro na etapa de onboarding dos novos clientes.',
                'type' => 'casual',
            ],
        );

        $operationsPost = Post::firstOrCreate(
            ['title' => 'Organização do Fluxo de Inventário'],
            [
                'user_id' => $users['camila']->id,
                'department_id' => $departments['operacoes']->id,
                'content' => 'Atualizamos o checklist de conferência de entradas e saídas para reduzir divergências nos relatórios semanais. Feedbacks da equipe são bem-vindos.',
                'type' => 'casual',
            ],
        );

        return [
            'climate' => $climatePost,
            'security' => $securityPost,
            'sales' => $salesPost,
            'operations' => $operationsPost,
        ];
    }

    /**
     * @param array<string, Post> $posts
     * @param array<string, User> $users
     */
    private function seedComments(array $posts, array $users): void
    {
        $climatePost = $posts['climate'];

        if ($climatePost->comments()->exists()) {
            return;
        }

        $rootComment = PostComment::create([
            'post_id' => $climatePost->id,
            'parent_id' => null,
            'user_id' => $users['ana']->id,
            'comment' => 'Muito bom o lembrete! Já respondi a pesquisa hoje pela manhã e o formulário está bem objetivo.',
        ]);

        $replyComment = PostComment::create([
            'post_id' => $climatePost->id,
            'parent_id' => $rootComment->id,
            'user_id' => $users['bruno']->id,
            'comment' => 'Também já concluí por aqui. Vai ajudar bastante a consolidar os pontos para o próximo ciclo.',
        ]);

        PostComment::create([
            'post_id' => $climatePost->id,
            'parent_id' => $replyComment->id,
            'user_id' => $users['mariana']->id,
            'comment' => 'Obrigado pelo retorno, pessoal! Assim que encerrar o prazo, compartilhamos um resumo geral.',
        ]);

        PostComment::create([
            'post_id' => $posts['security']->id,
            'parent_id' => null,
            'user_id' => $users['arthur']->id,
            'comment' => 'Se alguém precisar de apoio para configurar o autenticador no celular, pode chamar no canal de TI.',
        ]);
    }

    /**
     * @param array<string, User> $users
     */
    private function seedChatsAndMessages(array $users): void
    {
        $arthur = $users['arthur'];
        $ana = $users['ana'];
        $carlos = $users['carlos'];
        $bruno = $users['bruno'];

        // Conversa direta 1-a-1 entre Ana e Arthur
        $dmAna = Chat::where('is_group', false)
            ->whereHas('users', fn ($q) => $q->where('users.id', $arthur->id))
            ->whereHas('users', fn ($q) => $q->where('users.id', $ana->id))
            ->first();

        if (!$dmAna) {
            $dmAna = Chat::create([
                'name' => null,
                'is_group' => false,
            ]);
            $dmAna->users()->sync([$arthur->id, $ana->id]);
        }

        if ($dmAna->messages()->count() === 0) {
            $msg1 = Message::create([
                'chat_id' => $dmAna->id,
                'sender_id' => $ana->id,
                'text' => 'Oi, Arthur! Consegue revisar o layout da intranet antes do deploy?',
                'created_at' => Carbon::today()->setTime(14, 15),
            ]);

            Message::create([
                'chat_id' => $dmAna->id,
                'sender_id' => $arthur->id,
                'text' => 'Reviso sim, Ana. Já estou validando os últimos ajustes de tela.',
                'parent_id' => $msg1->id,
                'created_at' => Carbon::today()->setTime(14, 18),
            ]);
        }

        // Conversa em grupo: Squad Produto & TI
        $groupChat = Chat::firstOrCreate(
            ['name' => 'Squad Produto & TI', 'is_group' => true],
            ['is_group' => true],
        );

        $groupChat->users()->syncWithoutDetaching([
            $arthur->id,
            $carlos->id,
            $ana->id,
            $bruno->id,
        ]);

        if ($groupChat->messages()->count() === 0) {
            Message::create([
                'chat_id' => $groupChat->id,
                'sender_id' => $carlos->id,
                'text' => 'Endpoints principais e tempo real testados por aqui.',
                'created_at' => Carbon::today()->setTime(10, 5),
            ]);

            Message::create([
                'chat_id' => $groupChat->id,
                'sender_id' => $arthur->id,
                'text' => 'Perfeito, vamos preparar o ambiente de demonstração.',
                'created_at' => Carbon::today()->setTime(10, 12),
            ]);
        }
    }
}