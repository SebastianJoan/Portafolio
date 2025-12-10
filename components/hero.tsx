"use client"

import { useEffect, useState } from "react"
import { ArrowRight, Download, Github, Linkedin, Mail, MessageCircle, Twitter } from "lucide-react"
import { Button } from "@/components/ui/button"
import Image from "next/image"

import sgiraldomor from "@/public/assets/sgiraldomor.jpeg"

export default function Hero() {
  const [isVisible, setIsVisible] = useState(false)

  useEffect(() => {
    const id = requestAnimationFrame(() => {
      setIsVisible(true)
    })

    return () => cancelAnimationFrame(id)
  }, [])

  return (
    <section id="hero" className="min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
      
      {/* Animated background grid */}
      <div className="absolute inset-0 bg-[linear-gradient(to_right,#2a2a2a_1px,transparent_1px),linear-gradient(to_bottom,#2a2a2a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_50%,#000_70%,transparent_110%)] opacity-20" />

      <div className="container mx-auto px-4 relative z-10">
        <div
          className={`max-w-4xl  mx-auto text-center transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          {/* Glitch effect on name */}
          <div className="w-full flex justify-center my-4">
            <div className="h-auto w-32">
              <Image
                src={sgiraldomor}
                alt="Joan Sebastian Giraldo Morales"
                width={sgiraldomor.width}
                height={sgiraldomor.height}
                className="w-full h-full object-cover overflow-hidden rounded-full"
              />
            </div>
          </div>
          <div className="mb-6">
            <h1 className="text-5xl md:text-7xl font-bold mb-4 font-mono">
              <span className="text-primary glow-cyan">Joan Sebastian</span>
              <br />
              <span className="text-accent glow-magenta">Giraldo Morales</span>
            </h1>
          </div>

          <div className="mb-6 space-y-2">
            <p className="text-xl md:text-2xl text-muted-foreground font-mono">
              Ingeniero de Sistemas <span className="text-primary">|</span> Full Stack Developer 
              <span className="text-accent">|</span> CTO
            </p>
          </div>

          <div className="mb-8">
            <p className="text-2xl md:text-3xl font-bold text-balance">
              <span className="text-primary">&quot;</span>Code is my weapon.
              <br />
              Systems are my playground.
              <span className="text-accent">&quot;</span>
            </p>
          </div>

          <p className="text-lg text-muted-foreground mb-12 max-w-2xl mx-auto text-balance leading-relaxed">
            Especializado en arquitectura de sistemas productivos, desarrollo full stack y ciberseguridad. Construyendo
            soluciones robustas que impulsan negocios reales.
          </p>

          {/* CTA Buttons */}
          <div className="flex flex-col sm:flex-row gap-4 justify-center mb-12">
            <Button size="lg" className="bg-primary text-primary-foreground hover:bg-primary/90 font-semibold group">
              <Download className="w-5 h-5 mr-2 group-hover:animate-bounce" />
              <a href="/hv/HV.pdf" download="/hv/HV.pdf">
                Descargar CV
              </a> 
            </Button>
            <Button
              size="lg"
              variant="outline"
              className="border-primary text-primary hover:bg-primary hover:text-primary-foreground group bg-transparent"
              asChild
            >
              <a href="#projects">
                Ver Proyectos
                <ArrowRight className="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" />
              </a>
            </Button>
          </div>

          <div className="flex gap-6 justify-center mb-8">
            <a
              href="mailto:cto@overwatch.com.co"
              className="text-muted-foreground hover:text-primary transition-colors"
              aria-label="Email Empresarial"
              title="cto@overwatch.com.co"
            >
              <Mail className="w-6 h-6" />
            </a>
            <a
              href="https://linkedin.com/in/sgiraldomor"
              target="_blank"
              rel="noopener noreferrer"
              className="text-muted-foreground hover:text-primary transition-colors"
              aria-label="LinkedIn"
            >
              <Linkedin className="w-6 h-6" />
            </a>
            <a
              href="https://github.com/sgiraldomor"
              target="_blank"
              rel="noopener noreferrer"
              className="text-muted-foreground hover:text-primary transition-colors"
              aria-label="GitHub"
            >
              <Github className="w-6 h-6" />
            </a>
            <a
              href="https://twitter.com/sgiraldomor"
              target="_blank"
              rel="noopener noreferrer"
              className="text-muted-foreground hover:text-primary transition-colors"
              aria-label="Twitter"
            >
              <Twitter className="w-6 h-6" />
            </a>
          </div>

          <div className="flex justify-center mt-16 animate-bounce">
            <div className="w-6 h-10 border-2 border-primary rounded-full flex items-start justify-center p-2">
              <div className="w-1 h-2 bg-primary rounded-full animate-pulse" />
            </div>
          </div>
        </div>
      </div>

      <a
        href="https://wa.me/573000000000"
        target="_blank"
        rel="noopener noreferrer"
        className="fixed bottom-8 right-8 z-50 bg-[#25D366] hover:bg-[#20BA5A] text-white p-4 rounded-full shadow-lg hover:scale-110 transition-all group"
        aria-label="WhatsApp"
      >
        <MessageCircle className="w-6 h-6" />
        <span className="absolute right-full mr-3 top-1/2 -translate-y-1/2 bg-card px-3 py-2 rounded-md text-sm whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none border border-border">
          Contáctame por WhatsApp
        </span>
      </a>
    </section>
  )
}
