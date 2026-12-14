<?php

namespace Mesavolt\BootstrapIndicatorBundle\DataCollector;


use Composer\InstalledVersions;
use Composer\Semver\Semver;
use Symfony\Bundle\FrameworkBundle\DataCollector\AbstractDataCollector;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class BootstrapIndicatorCollector extends AbstractDataCollector
{
    public function collect(Request $request, Response $response, ?\Throwable $exception = null): void
    {
        $symfonyVersion = InstalledVersions::getVersion('symfony/http-kernel') ?? '0.0.0';

        $designVersion = '<6.2';
        if (Semver::satisfies($symfonyVersion, '>=8.2')) {
            $designVersion = '>= 8.2';
        } else if (Semver::satisfies($symfonyVersion, '>=6.2')) {
            $designVersion = '>= 6.2';
        }

        $this->data['design_version'] = $designVersion;
    }

    public function getDesignVersion(): string
    {
        return $this->data['design_version'];
    }

    public static function getTemplate(): ?string
    {
        return '@MesavoltBootstrapIndicator/DataCollector/bootstrap_indicator_data_collector.html.twig';
    }
}
