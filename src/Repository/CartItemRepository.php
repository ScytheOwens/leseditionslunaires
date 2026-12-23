<?php

namespace App\Repository;

use App\Entity\CartItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class CartItemRepository extends ServiceEntityRepository
{
    public const DEFAULT_ALIAS = 'cart_item';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CartItem::class);
    }

    public function findByCartIdQueryBuilder(string $cartId, ?QueryBuilder $qb = null, ?string $alias = self::DEFAULT_ALIAS): QueryBuilder
    {
        $cartItemCartParameter = sprintf(':%s_cart', $alias);

        if (!$qb) {
            $qb = $this->createQueryBuilder($alias);
        }

        return $qb
            ->andWhere($qb->expr()->eq(sprintf('%s.cart', $alias), $cartItemCartParameter))
            ->setParameter($cartItemCartParameter, $customerId)
        ;
    }

    public function findByReferenceQueryBuilder(string $reference, ?QueryBuilder $qb = null, ?string $alias = self::DEFAULT_ALIAS): QueryBuilder
    {
        $cartItemReferenceParameter = sprintf(':%s_reference', $alias);

        if (!$qb) {
            $qb = $this->createQueryBuilder($alias);
        }

        return $qb
            ->andWhere($qb->expr()->eq(sprintf('%s.reference', $alias), $cartItemReferenceParameter))
            ->setParameter($cartItemReferenceParameter, $reference)
        ;
    }

    public function findOneByReferenceAndCartId(string $reference, string $cartId): ?CartItem
    {
        $qb = $this->findByCartIdQueryBuilder($cartId);
        $qb = $this->findByReferenceQueryBuilder($reference, $qb);

        return $qb->getQuery()->getOneOrNullResult();
    }
}
