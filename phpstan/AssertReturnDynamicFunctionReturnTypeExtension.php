<?php

declare(strict_types=1);

namespace Cdn77\Functions\PHPStan;

use PhpParser\Node\Expr\FuncCall;
use PHPStan\Analyser\Scope;
use PHPStan\Analyser\TypeSpecifier;
use PHPStan\Analyser\TypeSpecifierAwareExtension;
use PHPStan\Analyser\TypeSpecifierContext;
use PHPStan\Node\Printer\ExprPrinter;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Type\DynamicFunctionReturnTypeExtension;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

use function assert;

final class AssertReturnDynamicFunctionReturnTypeExtension implements
    DynamicFunctionReturnTypeExtension,
    TypeSpecifierAwareExtension
{
    private TypeSpecifier $typeSpecifier;

    public function __construct(private ExprPrinter $exprPrinter)
    {
    }

    public function isFunctionSupported(FunctionReflection $functionReflection): bool
    {
        return $functionReflection->getName() === 'Cdn77\Functions\assert_return';
    }

    public function getTypeFromFunctionCall(
        FunctionReflection $functionReflection,
        FuncCall $functionCall,
        Scope $scope,
    ): Type|null {
        $valueArgument = $functionCall->getArgs()[0];
        $predicate = $functionCall->getArgs()[1]->value;
        assert($predicate instanceof FuncCall, 'Second argument of assert_return must be a function call');

        $call = new FuncCall($predicate->name, [$valueArgument], $predicate->getAttributes());

        $specifiedTypes = $this->typeSpecifier->specifyTypesInCondition(
            $scope,
            $call,
            TypeSpecifierContext::createTruthy(),
        );

        $originalExprString = $this->exprPrinter->printExpr($valueArgument->value);
        $assertedType = $specifiedTypes->getSureTypes()[$originalExprString][1] ?? null;

        return $assertedType !== null
            ? TypeCombinator::intersect($scope->getType($valueArgument->value), $assertedType)
            : null;
    }

    public function setTypeSpecifier(TypeSpecifier $typeSpecifier): void
    {
        $this->typeSpecifier = $typeSpecifier;
    }
}
