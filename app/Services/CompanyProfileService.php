<?php

declare(strict_types=1);

namespace App\Services;

final class CompanyProfileService
{
    /**
     * @return array<int, array{
     *     title: string,
     *     category: string,
     *     description: string,
     *     image: string,
     *     alt: string,
     *     anchor: string
     * }>
     */
    public function getFeaturedServices(): array
    {
        /** @var array<int, array{title: string, category: string, description: string, image: string, alt: string, anchor: string}> $services */
        $services = config('company.featured_services', []);

        return $services;
    }

    /**
     * @return array<int, string>
     */
    public function getValuePropositions(): array
    {
        /** @var array<int, string> $items */
        $items = config('company.value_propositions', []);

        return $items;
    }

    /**
     * @return array<int, string>
     */
    public function getServiceAreas(): array
    {
        /** @var array<int, string> $areas */
        $areas = config('company.service_areas', []);

        return $areas;
    }

    /**
     * @return array{
     *     history: array<int, string>,
     *     vision: string,
     *     missions: array<int, string>,
     *     coreValues: array<int, array{title: string, description: string}>,
     *     teamStructure: array<int, array{role: string, division: string, focus: string}>,
     *     legalDocuments: array<int, array{name: string, status: string, detail: string}>
     * }
     */
    public function getCompanyAboutData(): array
    {
        /** @var array{history: array<int, string>, vision: string, missions: array<int, string>, coreValues: array<int, array{title: string, description: string}>, teamStructure: array<int, array{role: string, division: string, focus: string}>, legalDocuments: array<int, array{name: string, status: string, detail: string}>} $about */
        $about = config('company.about', []);

        return $about;
    }

    /**
     * @return array{
     *     goods: array<int, array{title: string, description: string, image: string, specs: array<int, string>}>,
     *     services: array<int, array{title: string, description: string, image: string, specs: array<int, string>}>
     * }
     */
    public function getDetailedServices(): array
    {
        /** @var array{goods: array<int, array{title: string, description: string, image: string, specs: array<int, string>}>, services: array<int, array{title: string, description: string, image: string, specs: array<int, string>}>} $detailed */
        $detailed = config('company.detailed_services', []);

        return $detailed;
    }

    /**
     * @return array<int, array{step: string, title: string, description: string}>
     */
    public function getProcurementWorkflow(): array
    {
        /** @var array<int, array{step: string, title: string, description: string}> $workflow */
        $workflow = config('company.procurement_workflow', []);

        return $workflow;
    }

    /**
     * @return array{
     *     companyName: string,
     *     address: string,
     *     operationalHours: string,
     *     email: string,
     *     phone: string,
     *     whatsappNumber: string,
     *     whatsappMessage: string,
     *     mapEmbedUrl: string
     * }
     */
    public function getContactInfo(): array
    {
        /** @var array{companyName: string, address: string, operationalHours: string, email: string, phone: string, whatsappNumber: string, whatsappMessage: string, mapEmbedUrl: string} $contact */
        $contact = config('company.contact', []);

        return $contact;
    }
}
