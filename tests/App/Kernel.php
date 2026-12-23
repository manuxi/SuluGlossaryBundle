<?php

declare(strict_types=1);

namespace Manuxi\SuluGlossaryBundle\Tests\App;

use Manuxi\SuluGlossaryBundle\SuluGlossaryBundle;
use ReflectionClass;
use Sulu\Bundle\AudienceTargetingBundle\SuluAudienceTargetingBundle;
use Sulu\Bundle\AutomationBundle\SuluAutomationBundle;
use Sulu\Bundle\TestBundle\Kernel\SuluTestKernel;
use Symfony\Bundle\SecurityBundle\SecurityBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Task\TaskBundle\TaskBundle;

class Kernel extends SuluTestKernel
{
    public function registerBundles(): iterable
    {
        $bundles = [...parent::registerBundles()];
        $bundles[] = new TaskBundle();
        $bundles[] = new SuluAutomationBundle();
        $bundles[] = new SuluGlossaryBundle();

        if (!$this->isSecurityRegisteredBySulu()) {
            $bundles[] = new SecurityBundle();
        }

        foreach ($bundles as $key => $bundle) {
            if ($bundle instanceof SuluAudienceTargetingBundle) {
                unset($bundles[$key]);
            }
        }

        return $bundles;
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        parent::registerContainerConfiguration($loader);
        $loader->load(__DIR__ . '/config/config_' . $this->getContext() . '.yml');

        if (!$this->isSecurityRegisteredBySulu()) {
            $loader->load(__DIR__ . '/config/security_website.yml');
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getKernelParameters(): array
    {
        $parameters = parent::getKernelParameters();

        $gedmoReflection = new ReflectionClass(\Gedmo\Exception::class);
        $parameters['gedmo_directory'] = \dirname((string) $gedmoReflection->getFileName());

        return $parameters;
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    /**
     * False for the website context of Sulu 3.0, newer versions register the SecurityBundle in every context.
     */
    private function isSecurityRegisteredBySulu(): bool
    {
        foreach (parent::registerBundles() as $bundle) {
            if ($bundle instanceof SecurityBundle) {
                return true;
            }
        }

        return false;
    }
}
