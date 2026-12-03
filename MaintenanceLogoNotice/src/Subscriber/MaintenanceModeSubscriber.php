<?php declare(strict_types=1);

namespace DeinVendor\MaintenanceLogoNotice\Subscriber;

use Shopware\Storefront\Event\StorefrontRenderEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class MaintenanceModeSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            StorefrontRenderEvent::class => 'onStorefrontRender',
        ];
    }

    public function onStorefrontRender(StorefrontRenderEvent $event): void
    {
        $salesChannel = $event->getSalesChannelContext()->getSalesChannel();

        // maintenance ist eine Property des SalesChannel-Entities
        $event->setParameter('isMaintenanceMode', (bool) $salesChannel->getMaintenance());
    }
}
