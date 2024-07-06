<?php

namespace Ignf\GeocaptchaBundle\Constraints;

use Symfony\Component\Validator\Constraint;

class Geocaptcha extends Constraint
{
    public string $message = 'geocaptcha.captcha_invalid';
}
