<?php
include 'header.php';
include 'conexao.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<h1>Bem-vindo, <?php echo $_SESSION['user_nome']; ?></h1>

<div class="chart-container">
    <canvas id="tarefasChart"></canvas>
</div>

<script>
fetch('chart_data.php')
    .then(res => res.json())
    .then(data => {
        const ctx = document.getElementById('tarefasChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pendentes', 'Concluídas'],
                datasets: [{
                    data: [data.pendentes, data.concluidas],
                    backgroundColor: ['#f39c12', '#27ae60'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 14 } }
                    }
                }
            }
        });
    });
</script>

<?php include 'footer.php'; ?>
