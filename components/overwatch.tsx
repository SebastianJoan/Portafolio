"use client"

import { useEffect, useRef, useState } from "react"
import { Building2, Briefcase, TrendingUp } from "lucide-react"
import Image from "next/image"

import LogoOv from "@/public/assets/logo_ov/logo-o-vertical-blanco.png"

export default function Overwatch() {
  const [isVisible, setIsVisible] = useState(false)
  const sectionRef = useRef<HTMLElement>(null)

  useEffect(() => {
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsVisible(true)
        }
      },
      { threshold: 0.1 },
    )

    if (sectionRef.current) {
      observer.observe(sectionRef.current)
    }

    return () => observer.disconnect()
  }, [])

  return (
    <section id="overwatch" ref={sectionRef} className="py-24 bg-gradient-to-b from-card/30 to-background">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-5xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Mi Empresa
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="glass p-8 md:p-12 rounded-lg">
            <div className="grid md:grid-cols-[300px_1fr] gap-8 items-center">
              {/* Logo placeholder */}
              <div className="flex justify-center">
                <div className="w-64 h-64 rounded-lg border-2 border-dashed border-primary/30 flex items-center justify-center bg-card/50">
                  <div className="text-center p-4">
                     
                    <div className="w-full h-auto">
                      <Image
                        src={LogoOv}
                        alt="Logo de Overwatch"
                        width={LogoOv.width}
                        height={LogoOv.height}
                        className="w-full h-full object-cover"   
                      />
                    </div>
                  </div>
                </div>
              </div>

              {/* Company info */}
              <div>
                <div className="mb-6">
                  <h3 className="text-3xl md:text-4xl font-bold mb-2 text-balance">
                    <span className="text-primary glow-cyan">Overwatch</span>
                  </h3>
                  <a
                    href="https://overwatch.com.co"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="text-lg font-mono text-accent hover:text-primary transition-colors"
                  >
                    overwatch.com.co
                  </a>
                </div>

                <div className="flex items-center gap-3 mb-4">
                  <Briefcase className="w-6 h-6 text-primary flex-shrink-0" />
                  <p className="text-xl font-semibold">Cofundador & CTO</p>
                </div>

                <p className="text-muted-foreground text-lg leading-relaxed mb-6">
                  Empresa tecnológica especializada en soluciones de software empresarial, desarrollo de sistemas a
                  medida y consultoría en transformación digital. Liderando la visión técnica y arquitectura de
                  productos que impulsan la innovación.
                </p>

                <div className="grid sm:grid-cols-3 gap-4">
                  <div className="glass p-4 rounded-lg text-center">
                    <TrendingUp className="w-6 h-6 text-primary mx-auto mb-2" />
                    <p className="text-sm text-muted-foreground">Soluciones Enterprise</p>
                  </div>
                  <div className="glass p-4 rounded-lg text-center">
                    <Building2 className="w-6 h-6 text-accent mx-auto mb-2" />
                    <p className="text-sm text-muted-foreground">Desarrollo a Medida</p>
                  </div>
                  <div className="glass p-4 rounded-lg text-center">
                    <Briefcase className="w-6 h-6 text-primary mx-auto mb-2" />
                    <p className="text-sm text-muted-foreground">Consultoría Tech</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
