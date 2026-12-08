<?php
declare(strict_types=1);

class User
{
    public const ROLE_VISITEUR = 'VISITEUR';
    public const ROLE_CLIENT = 'CLIENT';
    public const ROLE_PHOTOGRAPHE = 'PHOTOGRAPHE';
    public const ROLE_ADMIN = 'ADMIN';

    private string $username;
    private string $role;

    public function __construct(string $username, string $role)
    {
        $roles = [self::ROLE_VISITEUR, self::ROLE_CLIENT, self::ROLE_PHOTOGRAPHE, self::ROLE_ADMIN];
        if (!in_array($role, $roles, true)) {
            throw new InvalidArgumentException('Rôle utilisateur inconnu.');
        }
        $this->username = $username;
        $this->role = $role;
    }

    public function getUsername(): string { return $this->username; }
    public function getRole(): string { return $this->role; }
    public function isVisitor(): bool { return $this->role === self::ROLE_VISITEUR; }
    public function isClient(): bool { return $this->role === self::ROLE_CLIENT; }
    public function isPhotographer(): bool { return $this->role === self::ROLE_PHOTOGRAPHE; }
    public function isAdmin(): bool { return $this->role === self::ROLE_ADMIN; }

    public function getMenuItems(): array
    {
        if ($this->isVisitor()) {
            return [
                'photos' => [
                    ['label' => 'Acheter', 'url' => 'index.php#catalogue'],
                    ['label' => 'Les plus populaires', 'url' => 'index.php#populaires'],
                    ['label' => 'Les nouveautés', 'url' => 'index.php#nouveautes']
                ],
                'tarifs' => ['label' => 'Tarifs', 'url' => 'index.php#tarifs'],
                'inscription' => ['label' => "S'inscrire", 'url' => 'index.php#inscription'],
                'connexion' => ['label' => "S'identifier", 'url' => 'login.php']
            ];
        }

        if ($this->isClient()) {
            return [
                'photos' => [
                    ['label' => 'Acheter', 'url' => 'index.php#catalogue'],
                    ['label' => 'Les plus populaires', 'url' => 'index.php#populaires'],
                    ['label' => 'Les nouveautés', 'url' => 'index.php#nouveautes']
                ],
                'tarifs' => ['label' => 'Tarifs', 'url' => 'index.php#tarifs'],
                'panier' => ['label' => 'Mon panier', 'url' => 'index.php#panier'],
                'achats' => ['label' => 'Mes achats', 'url' => 'index.php#mes-achats'],
                'compte' => ['label' => 'Mon compte', 'url' => 'index.php#mon-compte']
            ];
        }

        if ($this->isPhotographer()) {
            return [
                'photos' => [
                    ['label' => 'Mon catalogue', 'url' => 'index.php#catalogue'],
                    ['label' => 'Ajouter une photo', 'url' => 'index.php#ajouter-photo'],
                    ['label' => 'Mes ventes', 'url' => 'index.php#mes-ventes']
                ],
                'tarifs' => ['label' => 'Tarifs', 'url' => 'index.php#tarifs'],
                'profil' => ['label' => 'Mon profil', 'url' => 'index.php#mon-profil']
            ];
        }

        return [
            'photos' => [
                ['label' => 'Catalogue', 'url' => 'index.php#catalogue'],
                ['label' => 'Les nouveautés', 'url' => 'index.php#nouveautes']
            ],
            'administration' => [
                ['label' => 'Utilisateurs', 'url' => 'index.php#administration-utilisateurs'],
                ['label' => 'Photographies', 'url' => 'index.php#administration-photos'],
                ['label' => 'Catégories', 'url' => 'index.php#administration-categories']
            ]
        ];
    }
}
