<?php namespace Vankosoft\ApplicationBundle\Controller\ApplicationMonitoring;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Doctrine\Persistence\ManagerRegistry;

/**
 * Manual: https://medium.com/@vardhan.rishi/how-i-built-a-database-health-monitoring-system-with-php-prometheus-and-grafana-71573bad73f8
 */
class PrometheusExporterController extends AbstractController
{
    /** @var ManagerRegistry */
    protected $doctrine;
    
    public function __construct(
        ManagerRegistry $doctrine
    ) {
        $this->doctrine = $doctrine;
    }
    
    public function mariadbAction( Request $request ): Response
    {
        $prefix = $this->getParameter( 'vs_application.prometheus_exporter_prefix' );
        
        $connection = $this->doctrine->getManager()->getConnection();
        $result = $connection->executeQuery( "SHOW GLOBAL STATUS" );
        
        $metrics = [];
        while ( $row = $result->fetchAssociative() ) {
            $metrics[$row["Variable_name"]] = $row["Value"];
        }
        
        // Expose Prometheus-formatted metrics
        $responseText = "# HELP mariadb_uptime_seconds Number of seconds the database has been running\n";
        $responseText .= "# TYPE mariadb_uptime_seconds gauge\n";
        $responseText .= "{$prefix}_mariadb_uptime_seconds {$metrics['Uptime']}\n";
        
        $responseText .= "# HELP mariadb_threads_connected Number of currently open connections\n";
        $responseText .= "# TYPE mariadb_threads_connected gauge\n";
        $responseText .= "{$prefix}_mariadb_threads_connected {$metrics['Threads_connected']}\n";
        
        $responseText .= "# HELP mariadb_slow_queries Number of slow queries executed\n";
        $responseText .= "# TYPE mariadb_slow_queries counter\n";
        $responseText .= "{$prefix}_mariadb_slow_queries {$metrics['Slow_queries']}\n";
        
        $responseText .= "# HELP mariadb_queries_per_second Queries processed per second\n";
        $responseText .= "# TYPE mariadb_queries_per_second gauge\n";
        $responseText .= "{$prefix}_mariadb_queries_per_second {$metrics['Queries']}\n";
        
        $response = new Response( $responseText, Response::HTTP_OK );
        $response->headers->set( 'Content-Type', 'text/plain' );
        
        return $response;
    }
}