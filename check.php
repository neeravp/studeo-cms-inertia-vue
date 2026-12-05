<?php

declare(strict_types=1);

use Studeo\Check\Engine\RuleSet;
use Studeo\Check\Profiles\Cap1Rules;

if (! class_exists(CmsInertiaVueCheckRules::class, false)) {
    final class CmsInertiaVueCheckRules
    {
        public function rules(): RuleSet
        {
            return Cap1Rules::make()->rules();
        }
    }
}

return CmsInertiaVueCheckRules::class;
