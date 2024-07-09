<?php

namespace Ignf\GeocaptchaBundle\Constraints;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class GeocaptchaValidator extends ConstraintValidator
{
    public function __construct(
        private RequestStack $requestStack,
    ) {
    }

    /**
     * //
     * {@inheritDoc}
     */
    public function validate(mixed $value, Constraint $constraint)
    {
        dump($this->requestStack->getCurrentRequest()->request->all());

        $geocaptchaToken = $this->requestStack->getCurrentRequest()->request->get('geocaptchaToken');
        if (empty($geocaptchaToken)) {
            $this->addViolation($constraint);

            return;
        }

        // TODO : requête validation à l'Geocaptcha APi ici

        // si échec, ajouter la violation
        // $this->addViolation($constraint);
    }

    private function addViolation(Constraint $constraint): void
    {
        if (property_exists($constraint, 'message')) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
