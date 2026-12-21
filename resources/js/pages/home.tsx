import HeroSection from './sections/HeroSection'
import AboutSection from './sections/AboutSection'
import ServicesSection from './sections/ServicesSection'
import PricingSection from './sections/PricingSection'
import AchievementsSection from './sections/AchievementsSection'
import TechnologiesSection from './sections/TechnologiesSection'
// import ProjectsSection from './sections/ProjectsSection'
import ExamplesSection from './sections/ExamplesSection'
import PortfolioSection from './sections/PortfolioSection'
import ContactsSection from './sections/ContactsSection'

export default function Home() {
    return (
        <>
            <HeroSection />
            <ExamplesSection />
            <PortfolioSection />
            <AboutSection />
            <ServicesSection />
            <PricingSection />
            <AchievementsSection />
            <TechnologiesSection />
            {/*<ProjectsSection limit={3} />*/}
            <ContactsSection />
        </>
    )
}
