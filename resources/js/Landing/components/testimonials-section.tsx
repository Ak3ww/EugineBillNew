"use client"

"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarImage } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'
import { getContent } from '@/lib/utils'

type Testimonial = {
  name: string
  role: string
  quote: string
  avatar: string
}

const defaultTestimonials: Testimonial[] = [
  {
    name: 'Alexandra Mitchell',
    role: 'Senior Frontend Developer',
    quote: 'This platform has completely transformed our development workflow. The component system is so well-architected that even complex applications feel simple to build.',
    avatar: '/assets/avatars/female-1.svg'
  },
  {
    name: 'James Thompson',
    role: 'Technical Lead',
    quote: 'After trying countless frameworks, this is the one that finally clicked. The documentation is exceptional.',
    avatar: '/assets/avatars/male-1.svg'
  },
  {
    name: 'Priya Sharma',
    role: 'Product Designer',
    quote: 'The design system is beautiful and consistent. I can prototype ideas quickly and hand them off to developers with confidence that the implementation will match perfectly.',
    avatar: '/assets/avatars/female-2.svg'
  },
  {
    name: 'Robert Kim',
    role: 'Engineering Manager',
    quote: 'We migrated our entire application to this platform in just two weeks. The performance improvements were immediate.',
    avatar: '/assets/avatars/male-2.svg'
  },
  {
    name: 'Maria Santos',
    role: 'Full Stack Engineer',
    quote: 'The accessibility features are top-notch. Building inclusive applications has never been easier. Every component follows best practices out of the box.',
    avatar: '/assets/avatars/female-3.svg'
  },
  {
    name: 'Thomas Anderson',
    role: 'Solutions Architect',
    quote: 'Scalability was our biggest concern, but this platform handles enterprise-level complexity with ease.',
    avatar: '/assets/avatars/male-3.svg'
  }
]

export function TestimonialsSection() {
  const items: Testimonial[] = getContent('testimonials', defaultTestimonials)

  return (
    <section id="testimonials" className="py-24 sm:py-32">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" data-slot="badge" className="mb-4 text-foreground">
            {getContent('testimonials_badge', 'Testimonials')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            {getContent('testimonials_title', 'Empowering Innovation Worldwide')}
          </h2>
          <p className="text-lg text-muted-foreground">
            {getContent('testimonials_description', 'Join thousands of developers and teams who trust our platform to build exceptional digital experiences.')}
          </p>
        </div>

        {/* Testimonials Masonry Grid */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {items.map((testimonial, index) => (
            <Card key={index} data-slot="card" className="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border py-6 mb-6 break-inside-avoid shadow-none lg:mb-4">
              <CardContent data-slot="card-content" className="px-6">
                <div className="flex items-start gap-4">
                  <Avatar data-slot="avatar" className="relative flex overflow-hidden rounded-full bg-muted size-12 shrink-0">
                    <AvatarImage 
                      data-slot="avatar-image" 
                      className="aspect-square size-full" 
                      src={testimonial.avatar} 
                      alt={testimonial.name}
                      loading="lazy" 
                    />
                  </Avatar>
                  <div className="min-w-0 flex-1">
                    <a href="#" className="cursor-pointer">
                      <h3 className="font-medium hover:text-primary transition-colors text-foreground">
                        {testimonial.name}
                      </h3>
                    </a>
                    <span className="text-muted-foreground block text-sm tracking-wide">
                      {testimonial.role}
                    </span>
                  </div>
                </div>
                <blockquote className="mt-4">
                  <p className="text-sm leading-relaxed text-balance text-muted-foreground">
                    {testimonial.quote}
                  </p>
                </blockquote>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
