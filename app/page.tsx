import Navbar from "@/components/navbar"
import Hero from "@/components/hero"
import About from "@/components/about"
import Skills from "@/components/skills"
import Experience from "@/components/experience"
import Projects from "@/components/projects"
import Overwatch from "@/components/overwatch"
import Education from "@/components/education"
import Interests from "@/components/interests"
import Contact from "@/components/contact"
import Footer from "@/components/footer"

export default function Home() {
  return (
    <main className="relative">
      <Navbar />
      <Hero />
      <About />
      <Skills />
      <Experience />
      <Projects />
      <Overwatch />
      <Education />
      {/* <Interests /> */}
      <Contact />
      <Footer />
    </main>
  )
}
