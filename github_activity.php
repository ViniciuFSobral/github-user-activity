<form method="GET">
    <label>GitHub Username:</label>
    <input type="text" name="username" required>
    <button type="submit">Ver Atividade</button>
</form>

<?php
if (isset($_GET['username'])) {
    $username = htmlspecialchars($_GET['username']);

    // URL da API pública do GitHub
    $url = "https://api.github.com/users/$username/events/public";

    // User-Agent válido
    $options = [
        "http" => [
            "header" => "User-Agent: MyApp\r\n"
        ]
    ];
    $context = stream_context_create($options);

    $json = @file_get_contents($url, false, $context);

    if ($json === FALSE) {
        echo "<p>Erro: Usuário não encontrado ou API indisponível.</p>";
        exit;
    }

    $events = json_decode($json, true);

    if (empty($events)) {
        echo "<p>Nenhum evento recente encontrado para <strong>$username</strong>.</p>";
        exit;
    }

    echo "<h2>Últimos eventos de $username</h2>";
    echo "<ul>";

    foreach ($events as $event) {
        $type = $event['type'];
        $repo = $event['repo']['name'] ?? 'unknown';

        switch ($type) {
            case "PushEvent":
                $commits = count($event['payload']['commits']);
                echo "<li>Pushed $commits commits to $repo</li>";
                break;

            case "IssuesEvent":
                $action = $event['payload']['action'];
                $title = $event['payload']['issue']['title'];
                echo "<li>$action issue '$title' in $repo</li>";
                break;

            case "PullRequestEvent":
                $action = $event['payload']['action'];
                $title = $event['payload']['pull_request']['title'];
                echo "<li>$action pull request '$title' in $repo</li>";
                break;

            case "WatchEvent":
                echo "<li>Starred $repo</li>";
                break;

            default:
                echo "<li>$type in $repo</li>";
                break;
        }
    }

    echo "</ul>";
}
?>
