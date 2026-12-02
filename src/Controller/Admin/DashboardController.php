<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

        # Lista de modulos disponibles segun el Rol asignado.
        $modulos = [
            ['nombre' => 'Misiones', 'icono' => 'fa-route', 'crud' => MisionCrudController::class, 'rol' => 'ROLE_PILOTO'],
            ['nombre' => 'Archivos', 'icono' => 'fa-file', 'crud' => ArchivoCrudController::class, 'rol' => 'ROLE_PILOTO'],
            ['nombre' => 'Mantenimientos', 'icono' => 'fa-tools', 'crud' => MantenimientoCrudController::class, 'rol' => 'ROLE_PILOTO'],
            ['nombre' => 'Usuarios', 'icono' => 'fa-users', 'crud' => UserCrudController::class, 'rol' => 'ROLE_ADMIN'],
            ['nombre' => 'Establecimientos', 'icono' => 'fa-map', 'crud' => EstablecimientoCrudController::class, 'rol' => 'ROLE_ADMIN'],
            ['nombre' => 'Parcelas', 'icono' => 'fa-seedling', 'crud' => ParcelaCrudController::class, 'rol' => 'ROLE_ADMIN'],
            ['nombre' => 'Insumos', 'icono' => 'fa-box', 'crud' => InsumoCrudController::class, 'rol' => 'ROLE_ADMIN'],
            ['nombre' => 'Drones', 'icono' => 'fa-helicopter', 'crud' => DronCrudController::class, 'rol' => 'ROLE_ADMIN'],
            ['nombre' => 'Logs', 'icono' => 'fa-clipboard-list', 'crud' => LogEventoCrudController::class, 'rol' => 'ROLE_ADMIN'],
        ];

        #Comprobar el rol para renderizar un modulo 
        $modulosVisibles = [];
        foreach ($modulos as $modulo) {
            if ($this->isGranted($modulo['rol'])) {
                $modulo['url'] = $adminUrlGenerator->setController($modulo['crud'])->setAction('index')->generateUrl();
                $modulosVisibles[] = $modulo;
            }
        }

        # Si el Rol es superior a ROLE_USER, tiene acceso a operar con los modulos disponibles segundo su rol.
        $tieneRolOperativo = $this->isGranted('ROLE_PILOTO') || $this->isGranted('ROLE_SUPERVISOR') || $this->isGranted('ROLE_ADMIN');

        # Renderizado segun el rol.
        return $this->render('admin/dashboard.html.twig', [
            'modulos' => $modulosVisibles,
            'tieneRolOperativo' => $tieneRolOperativo,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('AgroDrone');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Inicio', 'fa fa-home');

        if ($this->isGranted('ROLE_PILOTO') || $this->isGranted('ROLE_SUPERVISOR') || $this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::section('Operaciones');
            yield MenuItem::linkTo(MisionCrudController::class, 'Misiones', 'fa fa-route');
            yield MenuItem::linkTo(ArchivoCrudController::class, 'Archivos', 'fa fa-file');
            yield MenuItem::linkTo(MantenimientoCrudController::class, 'Mantenimientos', 'fa fa-tools');
        }

        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::section('Administracion');
            yield MenuItem::linkTo(UserCrudController::class, 'Usuarios', 'fa fa-users');
            yield MenuItem::linkTo(EstablecimientoCrudController::class, 'Establecimientos', 'fa fa-map');
            yield MenuItem::linkTo(ParcelaCrudController::class, 'Parcelas', 'fa fa-seedling');
            yield MenuItem::linkTo(InsumoCrudController::class, 'Insumos', 'fa fa-box');
            yield MenuItem::linkTo(DronCrudController::class, 'Drones', 'fa fa-helicopter');
            yield MenuItem::linkTo(LogEventoCrudController::class, 'Logs', 'fa fa-clipboard-list');
        }

        yield MenuItem::section('Cuenta');
        yield MenuItem::linkToLogout('Cerrar sesion', 'fa fa-sign-out-alt');
    }
}
