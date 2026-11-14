<?php

namespace AliAslani\Apilex\Infer;

use AliAslani\Apilex\Infer\Extensions\ExpressionExceptionExtension;
use AliAslani\Apilex\Infer\Extensions\ExpressionTypeInferExtension;
use AliAslani\Apilex\Infer\Extensions\InferExtension;
use AliAslani\Apilex\Infer\Handler\ArrayHandler;
use AliAslani\Apilex\Infer\Handler\ArrayItemHandler;
use AliAslani\Apilex\Infer\Handler\AssignHandler;
use AliAslani\Apilex\Infer\Handler\ClassHandler;
use AliAslani\Apilex\Infer\Handler\CreatesScope;
use AliAslani\Apilex\Infer\Handler\ExceptionInferringExtensions;
use AliAslani\Apilex\Infer\Handler\ExpressionTypeInferringExtensions;
use AliAslani\Apilex\Infer\Handler\FunctionLikeHandler;
use AliAslani\Apilex\Infer\Handler\PhpDocHandler;
use AliAslani\Apilex\Infer\Handler\PropertyHandler;
use AliAslani\Apilex\Infer\Handler\ReturnHandler;
use AliAslani\Apilex\Infer\Handler\ThrowHandler;
use AliAslani\Apilex\Infer\Handler\UnsetHandler;
use AliAslani\Apilex\Infer\Scope\Index;
use AliAslani\Apilex\Infer\Scope\NodeTypesResolver;
use AliAslani\Apilex\Infer\Scope\Scope;
use AliAslani\Apilex\Infer\Scope\ScopeContext;
use AliAslani\Apilex\Infer\Services\FileNameResolver;
use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;
use WeakMap;

class TypeInferer extends NodeVisitorAbstract
{
    private array $handlers;

    public WeakMap $scopes;

    /**
     * @param  InferExtension[]  $extensions
     */
    public function __construct(
        private Index $index,
        public readonly FileNameResolver $nameResolver,
        private ?Scope $scope = null,
        array $extensions = [],
        array $handlers = [],
    ) {
        $this->handlers = [
            new FunctionLikeHandler,
            new AssignHandler,
            new UnsetHandler,
            new ClassHandler,
            new PropertyHandler,
            new ArrayHandler,
            new ArrayItemHandler,
            new ReturnHandler,
            new ThrowHandler,
            new ExpressionTypeInferringExtensions(array_values(array_filter(
                $extensions,
                fn ($ext) => $ext instanceof ExpressionTypeInferExtension,
            ))),
            new ExceptionInferringExtensions(array_values(array_filter(
                $extensions,
                fn ($ext) => $ext instanceof ExpressionExceptionExtension,
            ))),
            new PhpDocHandler,
            ...$handlers,
        ];

        $this->scopes = new WeakMap;
    }

    public function enterNode(Node $node)
    {
        $scope = $this->getOrCreateScope();

        foreach ($this->handlers as $handler) {
            if (! $handler->shouldHandle($node)) {
                continue;
            }

            if ($handler instanceof CreatesScope) {
                $this->scope = $handler->createScope($scope, $node);
                $this->scopes->offsetSet($node, $this->scope);
            }

            if (method_exists($handler, 'enter')) {
                $handler->enter($node, $this->scope);
            }
        }

        return null;
    }

    public function leaveNode(Node $node)
    {
        if ($node instanceof Node\Expr\CallLike && $this->scope) {
            $this->scope->calls[] = $node;
        }

        $shouldLeaveScope = false;

        foreach ($this->handlers as $handler) {
            if (! $handler->shouldHandle($node)) {
                continue;
            }

            if (method_exists($handler, 'leave')) {
                $handler->leave($node, $this->scope);
            }

            if ($handler instanceof CreatesScope) {
                $shouldLeaveScope = true;
            }
        }

        if ($shouldLeaveScope) {
            $this->scope = $this->scope->parentScope;
        }

        return null;
    }

    private function getOrCreateScope()
    {
        if (! isset($this->scope)) {
            $this->scope = new Scope(
                $this->index,
                new NodeTypesResolver,
                new ScopeContext,
                $this->nameResolver,
            );
        }

        return $this->scope;
    }

    public function getFunctionLikeScope(?Node $node): ?Scope
    {
        return $node ? $this->scopes->offsetGet($node) : null;
    }
}
