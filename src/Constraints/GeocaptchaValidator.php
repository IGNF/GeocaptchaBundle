<?php

namespace Ignf\GeocaptchaBundle\Constraints;

use Ignf\GeocaptchaBundle\Services\GeocaptchaApiService;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class GeocaptchaValidator extends ConstraintValidator
{
    public function __construct(
        private RequestStack $requestStack,
        private GeocaptchaApiService $geocaptchaApiService
    ) {
    }

    /**
     * //
     * {@inheritDoc}
     */
    public function validate(mixed $value, Constraint $constraint)
    {
        dump($this->requestStack->getCurrentRequest()->request->all());

        $geocaptchaToken = $this->requestStack->getCurrentRequest()->request->get('geocaptchaToken'); // le challengeId
        if (empty($geocaptchaToken)) {
            $this->addViolation($constraint);

            return;
        }

        // requête validation à l'Geocaptcha API
        $response = $this->geocaptchaApiService->validation($geocaptchaToken);

        if (!isset($response['result']) || true !== $response['result']) {
            $this->addViolation($constraint);

            return;
        }
    }

    private function addViolation(Constraint $constraint): void
    {
        if (property_exists($constraint, 'message')) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
